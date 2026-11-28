<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Enums\CallStatus;
use App\Jobs\Concerns\RefundsCallCost;
use App\Models\Call;
use Exception;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

final class InitiateCallJob implements ShouldBeUnique, ShouldQueue
{
    use Queueable, RefundsCallCost;

    public int $uniqueFor = 60;

    private ?Call $call = null;

    public function __construct(
        public readonly int $callId
    ) {}

    public function uniqueId(): string
    {
        return (string) $this->callId;
    }

    /**
     * @throws Throwable
     */
    public function handle(): void
    {
        $this->call = Call::with(['audio', 'caller.server', 'user'])
            ->withoutGlobalScopes()
            ->find($this->callId);

        if (! $this->call) {
            Log::warning("Call ID {$this->callId} not found in queue");

            return;
        }

        // Already settled — nothing to do.
        if (in_array($this->call->status, [CallStatus::Failed, CallStatus::Completed, CallStatus::Processing], true)) {
            return;
        }

        if (! $this->call->user) {
            $this->refundCallCost($this->callId, 'User not found');

            return;
        }

        if (! $this->call->audio) {
            $this->refundCallCost($this->callId, 'Audio record not found');

            return;
        }

        if (! $this->call->caller?->server) {
            $this->refundCallCost($this->callId, 'Caller/server configuration not found');

            return;
        }

        $audio = $this->call->audio;
        $audioPath = $audio->converted_path;

        // Converted WAV is missing. Try to recover it from the original audio
        // instead of immediately failing/refunding the call.
        if (! $audioPath || ! Storage::exists($audioPath)) {
            $originalPath = $audio->original_path;

            Log::warning('Converted audio file missing before call initiation', [
                'call_id' => $this->callId,
                'audio_id' => $audio->id,
                'converted_path' => $audioPath,
                'original_path' => $originalPath,
                'conversion_status' => $audio->conversion_status?->value,
            ]);

            if ($originalPath && Storage::exists($originalPath)) {
                ConvertAudioJob::dispatch($audio->id);

                Log::info('Audio conversion re-dispatched; call will retry', [
                    'call_id' => $this->callId,
                    'audio_id' => $audio->id,
                ]);

                $this->release(30);

                return;
            }

            $this->refundCallCost($this->callId, 'Audio file not found');

            return;
        }

        $this->initiateCall();
    }

    public function failed(Throwable $exception): void
    {
        try {
            $this->refundCallCost($this->callId, 'Job permanently failed: '.$exception->getMessage());
        } catch (Throwable $e) {
            Log::error('Refund failed during failed() handler', [
                'call_id' => $this->callId,
                'exception' => $e->getMessage(),
            ]);
        }

        Log::error('ProcessMarketingCall job failed', [
            'call_id' => $this->callId,
            'exception' => $exception->getMessage(),
        ]);
    }

    /**
     * @throws Throwable
     */
    private function initiateCall(): void
    {
        try {
            $server = $this->call->caller->server;

            if (config('app.local_call', false)) {
                $phone = '1111';
                $trunk = '2222';
                $callerName = '2222';
                $callerNumber = '2222';
            } else {
                $rawPhone = (string) $this->call->phone_number;
                // Strip + and non-numeric characters for telco SIP compatibility
                $phone = preg_replace('/[^0-9]/', '', $rawPhone);
                // Bangladesh national standard format: 01XXXXXXXXX (11 digits)
                if (str_starts_with($phone, '880') && mb_strlen($phone) === 13) {
                    $phone = mb_substr($phone, 2);
                }
                $trunk = $this->call->caller->trunk_name;
                $callerName = $this->call->caller->caller_name;
                $callerNumber = $this->call->caller->caller_number;

                // 1. Match gateway by name (case-insensitive)
                $matchedGw = \App\Models\Gateway::where('enabled', true)
                    ->whereRaw('LOWER(name) = ?', [mb_strtolower((string) $trunk)])
                    ->first();

                // 2. If not found by name, match by caller number
                if (! $matchedGw && ! empty($callerNumber)) {
                    $matchedGw = \App\Models\Gateway::where('enabled', true)
                        ->where(function ($q) use ($callerNumber) {
                            $q->where('from_user', $callerNumber)
                                ->orWhere('username', $callerNumber);
                        })
                        ->where(function ($q) {
                            $q->where('user_id', $this->call->user_id)
                                ->orWhere('user_id', $this->call->user?->parent_id);
                        })
                        ->first();

                    if (! $matchedGw) {
                        $matchedGw = \App\Models\Gateway::where('enabled', true)
                            ->where(function ($q) use ($callerNumber) {
                                $q->where('from_user', $callerNumber)
                                    ->orWhere('username', $callerNumber);
                            })
                            ->first();
                    }
                }

                if ($matchedGw) {
                    $trunk = $matchedGw->name;
                    if (! $matchedGw->is_online) {
                        $matchedGw->syncToFreeSwitch();
                    }
                }
            }

            // Audio path inside FreeSWITCH Docker container
            $audio = $this->call->audio;
            $fsAudio = '/var/lib/freeswitch/sounds/'.mb_ltrim($audio->converted_path, '/');
            $localAudioPath = Storage::path($audio->converted_path);
            if (file_exists($localAudioPath)) {
                $targetDir = escapeshellarg(dirname($fsAudio));
                $escapedLocal = escapeshellarg($localAudioPath);
                $escapedFsAudio = escapeshellarg($fsAudio);
                \Illuminate\Support\Facades\Process::run("docker exec voice-pro-freeswitch mkdir -p {$targetDir}");
                \Illuminate\Support\Facades\Process::run("docker cp {$escapedLocal} voice-pro-freeswitch:{$escapedFsAudio}");
            }

            // Determine if call is IVR or standard playback
            $isIvr = $this->call->ivr_campaign_id !== null || $this->call->type === \App\Enums\CallType::IVR;
            if ($isIvr) {
                $this->call->loadMissing(['ivrCampaign', 'user']);
                $ivrVars = [];
                $domain = $this->call->user?->custom_domain
                    ?: ($this->call->user?->username ? $this->call->user->username.'-vsms.softcents.com' : 'vsms.softcents.com');
                $ivrVars[] = "domain_name='{$domain}'";

                if ($this->call->ivrCampaign && ! empty($this->call->ivrCampaign->key_actions)) {
                    foreach ($this->call->ivrCampaign->key_actions as $action) {
                        $key = (string) ($action['key'] ?? '');
                        $fwd = (string) ($action['forward_to'] ?? '');
                        if (! empty($fwd)) {
                            $cleanFwd = preg_replace('/[^0-9]/', '', (string) $fwd);
                            if (str_starts_with($cleanFwd, '880') && mb_strlen($cleanFwd) === 13) {
                                $cleanFwd = mb_substr($cleanFwd, 2);
                            }
                            $ivrVars[] = "ivr_fwd_{$key}='{$cleanFwd}'";
                            if ($key === '1') {
                                $ivrVars[] = "ivr_forward_to='{$cleanFwd}'";
                            }
                        }
                    }
                }

                $ivrVarsString = implode(',', $ivrVars);

                $cmd = sprintf(
                    "bgapi originate {originate_timeout=60,ignore_early_media=true,absolute_codec_string='PCMA,PCMU',origination_caller_id_name='%s',origination_caller_id_number='%s',call_id='%s',campaign_id='%s',ivr_campaign_id='%s',ivr_sound='%s',%s}sofia/gateway/%s/%s ivr_prompt XML default",
                    addslashes($callerName),
                    addslashes($callerNumber),
                    $this->callId,
                    $this->call->campaign_id ?? '',
                    $this->call->ivr_campaign_id ?? '',
                    addslashes($fsAudio),
                    $ivrVarsString,
                    $trunk,
                    $phone
                );
            } else {
                $app = sprintf('playback(%s)', $fsAudio);

                // FreeSWITCH originate command
                // ignore_early_media=true ensures FreeSWITCH waits for real 200 OK answer before audio playback
                $cmd = sprintf(
                    "bgapi originate {originate_timeout=60,ignore_early_media=true,absolute_codec_string='PCMA,PCMU',origination_caller_id_name='%s',origination_caller_id_number='%s',call_id='%s',campaign_id='%s',ivr_campaign_id='%s'}sofia/gateway/%s/%s &%s",
                    addslashes($callerName),
                    addslashes($callerNumber),
                    $this->callId,
                    $this->call->campaign_id ?? '',
                    $this->call->ivr_campaign_id ?? '',
                    $trunk,
                    $phone,
                    $app
                );
            }

            $result = $server->executeEslCommand($cmd);

            if (! $result['success'] || ! $result['job_uuid']) {
                Log::error("FreeSWITCH ESL originate failed for Call ID {$this->call->id}", [
                    'command' => $cmd,
                    'result' => $result,
                ]);

                $this->refundCallCost($this->callId, 'SoftSWITCH originate failed: '.($result['output'] ?? 'Unknown error'));

                return;
            }

            $uniqueId = $result['job_uuid'];

            $this->call->update([
                'unique_id' => $uniqueId,
                'status' => CallStatus::Processing,
                'initiated_at' => $this->call->initiated_at ?? now(),
            ]);
        } catch (Exception $e) {
            Log::error("Exception during FreeSWITCH originate for Call ID {$this->call->id}", [
                'exception' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            $this->refundCallCost($this->callId, 'Server ESL exception: '.$e->getMessage());
        }
    }
}
