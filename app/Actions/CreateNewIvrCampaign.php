<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\AudioApproval;
use App\Enums\AudioConversionStatus;
use App\Enums\AudioTTSStatus;
use App\Enums\AudioType;
use App\Enums\CallInterface;
use App\Enums\CallStatus;
use App\Enums\CallType;
use App\Enums\TransactionType;
use App\Models\Audio;
use App\Models\Call;
use App\Models\Group;
use App\Models\IvrCampaign;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;
use Throwable;

final class CreateNewIvrCampaign
{
    /**
     * Create a new IVR campaign, generate/attach audio, and reserve cost.
     *
     * @throws Throwable
     */
    public function handle(User $user, array $input, CallInterface $interface = CallInterface::Web): IvrCampaign
    {
        $campaign = DB::transaction(function () use ($user, $input, $interface): IvrCampaign {
            $audioMode = $input['audio_mode'] ?? 'upload';
            $audio = null;

            if ($audioMode === 'prompt' && ! empty($input['prompt_text'])) {
                // Customer created prompt (TTS)
                $audio = $user->audio()->create([
                    'title' => ($input['title'] ?? 'IVR') . ' (TTS Prompt)',
                    'type' => AudioType::TTS,
                    'message' => $input['prompt_text'],
                    'tts_artist_id' => $input['tts_artist_id'] ?? null,
                    'approval' => AudioApproval::Approved,
                    'tts_status' => AudioTTSStatus::Pending,
                    'conversion_status' => AudioConversionStatus::Pending,
                ]);
            } elseif ($audioMode === 'upload' && ! empty($input['audio_file'])) {
                // Customer uploaded new audio file directly
                $audio = $user->audio()->create([
                    'title' => ($input['title'] ?? 'IVR') . ' (Uploaded Audio)',
                    'type' => AudioType::Upload,
                    'original_path' => $input['audio_file'],
                    'approval' => AudioApproval::Approved,
                    'conversion_status' => AudioConversionStatus::Pending,
                ]);
            } elseif (! empty($input['audio_id'])) {
                // Customer selected existing audio
                $audio = Audio::withoutGlobalScopes()
                    ->where('user_id', $user->id)
                    ->whereKey($input['audio_id'])
                    ->first();
            }

            if (! $audio) {
                throw new Exception('Audio is required. Please upload audio, select an existing audio, or provide a TTS prompt.');
            }

            $group = Group::withoutGlobalScopes()
                ->withCount('contacts')
                ->whereKey($input['group_id'])
                ->firstOrFail();

            $totalContacts = (int) $group->contacts_count;
            if ($totalContacts <= 0) {
                throw new Exception('The selected contact group has no contacts.');
            }

            $lockedUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $pulseRate = (float) ($lockedUser->effective_pulse_rate ?? $lockedUser->pulse_rate ?: 0.25);
            $costPerCall = (float) ($audio->cost > 0 ? $audio->cost : $pulseRate);
            $totalCost = $costPerCall * $totalContacts;

            if (! $lockedUser->hasEnoughBalance($totalCost)) {
                throw new Exception("Insufficient balance. Required: ৳{$totalCost}, Available: ৳{$lockedUser->balance}");
            }

            $campaign = $user->ivrCampaigns()->create([
                'caller_id' => $input['caller_id'],
                'audio_id' => $audio->id,
                'group_id' => $group->id,
                'title' => $input['title'],
                'description' => $input['description'] ?? null,
                'type' => $input['type'] ?? 'order_confirm',
                'audio_mode' => $audioMode,
                'prompt_text' => $input['prompt_text'] ?? null,
                'key_actions' => $input['key_actions'] ?? [],
                'webhook_url' => $input['webhook_url'] ?? null,
                'webhook_secret' => $input['webhook_secret'] ?? null,
                'timeout_seconds' => (int) ($input['timeout_seconds'] ?? 8),
                'status' => 'processing',
                'total_calls' => $totalContacts,
                'completed_calls' => 0,
                'scheduled_at' => $input['scheduled_at'] ?? null,
            ]);

            $lockedUser->decrement('balance', $totalCost);

            $campaign->transactions()->create([
                'user_id' => $lockedUser->id,
                'type' => TransactionType::Debit,
                'amount' => $totalCost,
                'balance_before' => $lockedUser->balance + $totalCost,
                'balance_after' => $lockedUser->balance,
                'currency' => 'BDT',
                'description' => "Reserved balance for IVR campaign #{$campaign->id} ({$campaign->title})",
            ]);

            $now = now();
            $group->contacts()->chunkById(1000, function ($contacts) use ($campaign, $costPerCall, $interface, $now, $audio) {
                $payload = [];
                foreach ($contacts as $contact) {
                    $payload[] = [
                        'user_id' => $campaign->user_id,
                        'ivr_campaign_id' => $campaign->id,
                        'campaign_id' => null,
                        'caller_id' => $campaign->caller_id,
                        'audio_id' => $audio->id,
                        'contact_id' => $contact->id,
                        'phone_number' => $contact->phone_number,
                        'status' => CallStatus::Pending,
                        'type' => CallType::IVR,
                        'interface' => $interface,
                        'scheduled_at' => $campaign->scheduled_at,
                        'cost' => $costPerCall,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                Call::insert($payload);
            });

            return $campaign;
        });

        // Instant dispatch for immediate IVR campaigns
        if (empty($campaign->scheduled_at) || $campaign->scheduled_at <= now()) {
            try {
                \Illuminate\Support\Facades\Artisan::call('calls:dispatch');
            } catch (\Throwable) {
                // Background scheduler will pick it up
            }
        }

        return $campaign;
    }
}
