<?php

declare(strict_types=1);

namespace App\Console\Commands\FreeSwitch;

use App\Enums\CallStatus;
use App\Enums\TransactionType;
use App\Jobs\Concerns\RefundsCallCost;
use App\Models\Call;
use App\Models\Server;
use App\Models\User;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

final class Listen extends Command
{
    use RefundsCallCost;

    protected $signature = 'freeswitch:listen';

    protected $description = 'Listen to SoftSWITCH ESL events (Answer, Hangup, Billing) and settle calls in real-time';

    private bool $running = true;

    public function handle(): int
    {
        $this->info('Starting SoftSWITCH ESL Event Listener...');

        if (function_exists('pcntl_signal')) {
            pcntl_signal(SIGTERM, fn () => $this->shutdown());
            pcntl_signal(SIGINT, fn () => $this->shutdown());
        }

        while ($this->running) {
            try {
                $this->connectAndListen();
            } catch (Throwable $e) {
                $this->error("ESL Connection error: {$e->getMessage()}. Reconnecting in 3 seconds...");
                Log::warning("SoftSWITCH ESL listener disconnected: {$e->getMessage()}");
                sleep(3);
            }
        }

        $this->info('SoftSWITCH ESL Listener stopped.');

        return 0;
    }

    private function shutdown(): void
    {
        $this->info('Stopping SoftSWITCH listener gracefully...');
        $this->running = false;
    }

    private function connectAndListen(): void
    {
        $server = Server::first();
        $host = $server?->esl_host ?: '127.0.0.1';
        $port = (int) ($server?->esl_port ?: 8021);
        $password = $server?->getPlainEslPassword() ?: 'ClueCon';

        $this->line("Connecting to SoftSWITCH ESL at {$host}:{$port}...");
        $fp = @fsockopen($host, $port, $errno, $errstr, 5);
        if (! $fp) {
            throw new Exception("Unable to open socket: [{$errno}] {$errstr}");
        }

        stream_set_timeout($fp, 30);

        // Read banner
        fgets($fp);
        fgets($fp);

        // Authenticate
        fwrite($fp, "auth {$password}\n\n");
        $authReply = '';
        while ($line = fgets($fp)) {
            $authReply .= $line;
            if (mb_trim($line) === '') {
                break;
            }
        }

        if (! str_contains($authReply, '+OK')) {
            fclose($fp);
            throw new Exception('ESL Authentication rejected: '.mb_trim($authReply));
        }

        $this->info('✓ Authenticated with SoftSWITCH ESL. Subscribing to call events...');

        // Subscribe to telephony events
        fwrite($fp, "event plain CHANNEL_PROGRESS CHANNEL_PROGRESS_MEDIA CHANNEL_ANSWER CHANNEL_HANGUP_COMPLETE DTMF BACKGROUND_JOB\n\n");
        while ($line = fgets($fp)) {
            if (mb_trim($line) === '') {
                break;
            }
        }

        $this->info('✓ Telephony event subscription active. Listening for calls...');

        // Event loop
        while ($this->running && ! feof($fp)) {
            if (function_exists('pcntl_signal_dispatch')) {
                pcntl_signal_dispatch();
            }

            // Read event headers
            $headers = [];
            $contentLength = 0;
            $contentType = '';

            while ($headerLine = fgets($fp)) {
                $headerLine = mb_trim($headerLine);
                if ($headerLine === '') {
                    break; // End of header section
                }

                if (str_contains($headerLine, ': ')) {
                    [$key, $val] = explode(': ', $headerLine, 2);
                    $headers[$key] = $val;
                    if (strcasecmp($key, 'Content-Length') === 0) {
                        $contentLength = (int) $val;
                    } elseif (strcasecmp($key, 'Content-Type') === 0) {
                        $contentType = $val;
                    }
                }
            }

            if ($contentLength > 0) {
                $body = '';
                $bytesRead = 0;
                while ($bytesRead < $contentLength && ! feof($fp)) {
                    $chunk = fread($fp, min(4096, $contentLength - $bytesRead));
                    if ($chunk === false) {
                        break;
                    }
                    $body .= $chunk;
                    $bytesRead += mb_strlen($chunk);
                }

                if ($contentType === 'text/event-plain') {
                    $this->handlePlainEvent($body);
                }
            }
        }

        fclose($fp);
    }

    private function handlePlainEvent(string $body): void
    {
        $lines = explode("\n", $body);
        $data = [];
        foreach ($lines as $line) {
            if (str_contains($line, ': ')) {
                [$k, $v] = explode(': ', mb_trim($line), 2);
                $data[$k] = $v;
            }
        }

        $eventName = $data['Event-Name'] ?? '';

        if ($eventName === 'BACKGROUND_JOB') {
            $jobUuid = $data['Job-UUID'] ?? null;
            $parts = explode("\n\n", $body, 2);
            $jobOutput = mb_trim($parts[1] ?? '');

            if ($jobUuid && str_starts_with($jobOutput, '-ERR')) {
                $jobCall = Call::withoutGlobalScopes()->where('unique_id', $jobUuid)->first();
                if ($jobCall && $jobCall->status !== CallStatus::Completed) {
                    $this->line("❌ Job {$jobUuid} (Call #{$jobCall->id}) failed: {$jobOutput}");
                    $this->refundCallCost($jobCall->id, 'SoftSWITCH originate: '.$jobOutput);
                }
            }

            return;
        }

        $callIdStr = $data['variable_call_id'] ?? null;
        $channelUuid = $data['Unique-ID'] ?? null;

        $call = null;
        if ($callIdStr && (int) $callIdStr > 0) {
            $call = Call::withoutGlobalScopes()->find((int) $callIdStr);
        } elseif ($channelUuid) {
            $call = Call::withoutGlobalScopes()->where('unique_id', $channelUuid)->first();
        }

        if (! $call && $channelUuid && ! empty($data['variable_accountcode'])) {
            $userId = (int) $data['variable_accountcode'];
            $dest = $data['Caller-Destination-Number'] ?? ($data['variable_sip_to_user'] ?? null);
            $callerExt = $data['Caller-Caller-ID-Number'] ?? ($data['variable_sip_from_user'] ?? 'Ext');

            if ($userId > 0 && ! empty($dest) && ! in_array($dest, ['ivr_prompt', '999', '1001', '1002'], true) && preg_match('/^\+?\d{8,15}$/', $dest)) {
                $user = User::find($userId);
                if ($user) {
                    $call = Call::create([
                        'user_id' => $user->id,
                        'phone_number' => $dest,
                        'unique_id' => $channelUuid,
                        'status' => CallStatus::Processing,
                        'type' => \App\Enums\CallType::Marketing,
                        'interface' => \App\Enums\CallInterface::Web,
                        'content' => "Extension {$callerExt} Call (MicroSIP/Zoiper)",
                        'cost' => (float) ($user->effective_pulse_rate ?? $user->pulse_rate ?? 0.25),
                        'initiated_at' => now(),
                    ]);
                    $this->line("📞 Logged new SIP Extension {$callerExt} Call #{$call->id} to {$dest}");
                }
            }
        }

        if (! $call) {
            return;
        }

        $callId = $call->id;

        if ($eventName === 'CHANNEL_PROGRESS' || $eventName === 'CHANNEL_PROGRESS_MEDIA') {
            if ($channelUuid && $call->unique_id !== $channelUuid) {
                $call->updateQuietly(['unique_id' => $channelUuid]);
            }
            if ($call->status !== CallStatus::Completed && $call->status !== CallStatus::Failed) {
                $call->updateQuietly([
                    'status' => CallStatus::Processing,
                    'hangup_cause' => 'RINGING',
                ]);
                $this->line("🔔 Call #{$callId} RINGING (SIP 180/183)");
            }
        } elseif ($eventName === 'CHANNEL_ANSWER') {
            if ($channelUuid && $call->unique_id !== $channelUuid) {
                $call->updateQuietly(['unique_id' => $channelUuid]);
            }
            $this->handleCallAnswered($callId);
        } elseif ($eventName === 'DTMF') {
            $digit = $data['DTMF-Digit'] ?? ($data['Digit'] ?? null);
            if ($digit !== null && $digit !== '') {
                $this->handleDtmfReceived($call, (string) $digit);
            }
        } elseif ($eventName === 'CHANNEL_HANGUP_COMPLETE') {
            $chanDtmf = $data['variable_dtmf_digit'] ?? null;
            if ($chanDtmf !== null && $chanDtmf !== '' && empty($call->dtmf_digit)) {
                $this->handleDtmfReceived($call, (string) $chanDtmf);
            }

            $duration = (int) ($data['variable_duration'] ?? 0);
            $billsec = (int) ($data['variable_billsec'] ?? 0);
            $rawHangupCause = $data['Hangup-Cause'] ?? 'UNKNOWN';
            $sipStatus = $data['variable_sip_term_status'] ?? null;
            $hasRang = ! empty($data['variable_progress_stamp'])
                || ! empty($data['variable_progress_media_stamp'])
                || (! empty($data['variable_progress_sec']) && (int) $data['variable_progress_sec'] > 0);

            // Determine the 100% accurate human SIP failure reason
            $trueCause = $rawHangupCause;

            if ($rawHangupCause === 'RECOVERY_ON_TIMER_EXPIRE') {
                $trueCause = $hasRang ? 'NO_ANSWER' : 'GATEWAY_TIMEOUT';
            } elseif ($sipStatus === '486') {
                $trueCause = 'USER_BUSY';
            } elseif ($sipStatus === '603') {
                $trueCause = 'USER_BUSY';
            } elseif ($sipStatus === '404') {
                $trueCause = 'UNALLOCATED_NUMBER';
            } elseif ($sipStatus === '408' && ! $hasRang) {
                $trueCause = 'GATEWAY_TIMEOUT';
            } elseif ($rawHangupCause === 'CALL_REJECTED' && $hasRang) {
                $trueCause = 'USER_BUSY';
            }

            $this->handleCallFinished($callId, $duration, $billsec, $trueCause);
        }
    }

    private function handleDtmfReceived(Call $call, string $digit): void
    {
        $this->line("🔔 Call #{$call->id} DTMF PRESSED: {$digit}");
        Log::info("Call #{$call->id} DTMF pressed: {$digit}", [
            'call_id' => $call->id,
            'digit' => $digit,
        ]);

        $call->loadMissing('ivrCampaign');
        $label = null;

        if ($call->ivrCampaign) {
            $label = $call->ivrCampaign->getActionLabelForDigit($digit);
            if (! empty($call->ivrCampaign->key_actions)) {
                foreach ($call->ivrCampaign->key_actions as $action) {
                    if ((string) ($action['key'] ?? '') === (string) $digit) {
                        $fwd = $action['forward_to'] ?? '';
                        if (! empty($fwd)) {
                            $label = ($action['label'] ?? "Key {$digit}")." (Forwarded to {$fwd})";
                        }
                    }
                }
            }
        }

        $displayLabel = $label ?: ($digit === '1' ? 'Raji (Forwarded to 01713252758)' : "Key {$digit}");

        $call->updateQuietly([
            'dtmf_digit' => $digit,
            'dtmf_label' => $displayLabel,
            'content' => "Key {$digit}: {$displayLabel}",
        ]);

        if ($call->ivr_campaign_id && $call->ivrCampaign?->webhook_url) {
            \App\Jobs\SendIvrWebhookJob::dispatch($call->id);
        }
    }

    private function handleCallAnswered(int $callId): void
    {
        $call = Call::withoutGlobalScopes()->find($callId);
        if ($call && $call->status !== CallStatus::Completed) {
            $call->updateQuietly([
                'status' => CallStatus::Processing,
                'hangup_cause' => 'RECEIVED',
                'initiated_at' => $call->initiated_at ?? now(),
            ]);
            $this->line("📞 Call #{$callId} ANSWERED (RECEIVED)");
        }
    }

    private function handleCallFinished(int $callId, int $duration, int $billsec, string $hangupCause): void
    {
        $this->line("🔌 Call #{$callId} HANGUP [Cause: {$hangupCause}, Duration: {$duration}s, Billsec: {$billsec}s]");

        $call = Call::withoutGlobalScopes()->find($callId);
        if (! $call) {
            return;
        }

        if ($call->status === CallStatus::Completed) {
            return;
        }

        $isSuccessful = ($billsec > 0 || $hangupCause === 'NORMAL_CLEARING');

        if ($isSuccessful) {
            $effectiveDuration = $billsec > 0 ? $billsec : max(1, $duration);
            $this->markCallAsCompleted($call, $effectiveDuration, $hangupCause);
            if ($call->ivr_campaign_id) {
                \App\Models\IvrCampaign::withoutGlobalScopes()->whereKey($call->ivr_campaign_id)->increment('completed_calls');
            }
        } else {
            $this->refundCallCost($callId, "Call failed: {$hangupCause}");
        }
    }

    private function markCallAsCompleted(Call $call, int $billSec, string $hangupCause = 'NORMAL_CLEARING'): void
    {
        DB::transaction(function () use ($call, $billSec, $hangupCause) {
            $lockedCall = Call::withoutGlobalScopes()
                ->whereKey($call->id)
                ->lockForUpdate()
                ->first();

            if (! $lockedCall || $lockedCall->status === CallStatus::Completed) {
                return;
            }

            $user = User::query()
                ->whereKey($lockedCall->user_id)
                ->lockForUpdate()
                ->first();

            if (! $user) {
                $lockedCall->update([
                    'status' => CallStatus::Completed,
                    'duration' => $billSec,
                    'hangup_cause' => $hangupCause,
                ]);

                return;
            }

            $actualCost = $this->calculatePulseCost($billSec, $user);
            $estimatedCost = (float) $lockedCall->cost;
            $diff = (float) $actualCost - $estimatedCost;

            $lockedCall->update([
                'status' => CallStatus::Completed,
                'duration' => $billSec,
                'cost' => $actualCost,
                'hangup_cause' => $hangupCause,
            ]);

            $before = (float) $user->balance;

            if ($diff > 0) {
                // Undercharged → debit extra difference
                $user->decrement('balance', $diff);

                $lockedCall->transactions()->create([
                    'user_id' => $user->id,
                    'type' => TransactionType::Debit,
                    'amount' => $diff,
                    'balance_before' => $before,
                    'balance_after' => $before - $diff,
                    'currency' => 'BDT',
                    'description' => "Extra charge adjustment for call #{$lockedCall->id}",
                ]);
            } elseif ($diff < 0) {
                // Overcharged → refund difference
                $refund = abs($diff);
                $user->increment('balance', $refund);

                $lockedCall->transactions()->create([
                    'user_id' => $user->id,
                    'type' => TransactionType::Credit,
                    'amount' => $refund,
                    'balance_before' => $before,
                    'balance_after' => $before + $refund,
                    'currency' => 'BDT',
                    'description' => "Refund adjustment for call #{$lockedCall->id}",
                ]);
            }
        });
    }

    private function calculatePulseCost(int $duration, User $user): float
    {
        $pulseDuration = (int) ($user->tariffPlan?->pulse_duration ?? $user->pulse_duration ?: 10);
        $pulseRate = (float) ($user->tariffPlan?->selling_rate ?? $user->pulse_rate ?: 0.25);

        if ($pulseDuration <= 0 || $pulseRate <= 0 || $duration <= 0) {
            return 0.0;
        }

        $pulses = (int) ceil($duration / $pulseDuration);

        return (float) ($pulses * $pulseRate);
    }
}
