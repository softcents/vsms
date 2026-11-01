<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\CallInterface;
use App\Enums\CallType;
use App\Enums\TransactionType;
use App\Exceptions\BusinessException;
use App\Models\Call;
use App\Models\IvrCampaign;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Throwable;

final class CreateNewCall
{
    /**
     * Create a new call and reserve its estimated cost.
     *
     * @throws Throwable
     */
    public function handle(User $user, array $input, CallInterface $interface = CallInterface::Web): Call
    {
        $call = DB::transaction(function () use ($user, $input, $interface): Call {
            $isIvr = ($input['call_mode'] ?? '') === 'ivr';

            // Filter out non-call columns before creating call record
            $callData = collect($input)->except([
                'call_mode', 'key_1_label', 'key_1_forward', 'key_2_label', 'webhook_url'
            ])->toArray();

            /** @var Call $call */
            $call = $user->calls()->create(array_merge($callData, [
                'interface' => $interface,
                'type' => $isIvr ? CallType::IVR : ($callData['type'] ?? CallType::Marketing),
            ]));

            $lockedUser = User::whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $call->loadMissing(['audio', 'caller']);

            if (! $call->audio) {
                throw new BusinessException('Audio not found');
            }

            $isScheduled = ! empty($input['scheduled_at']) && $input['scheduled_at'] > now();
            if (! $isScheduled && (! $call->caller || ! $call->caller->enabled || ! $call->caller->is_online)) {
                throw new BusinessException('The selected caller ID / gateway is currently offline. Please verify gateway registration before placing calls.');
            }

            $cost = $call->audio->cost;

            if (! $lockedUser->hasEnoughBalance($cost)) {
                throw new BusinessException('Insufficient balance');
            }

            $lockedUser->decrement('balance', $cost);

            $call->transactions()->create([
                'user_id' => $lockedUser->id,
                'type' => TransactionType::Debit,
                'amount' => $cost,
                'balance_before' => $lockedUser->balance + $cost,
                'balance_after' => $lockedUser->balance,
                'currency' => 'BDT',
                'description' => "Reserved balance for call $call->id",
            ]);

            $call->update(['cost' => $cost]);

            if ($isIvr) {
                $campaign = IvrCampaign::withoutGlobalScopes()->create([
                    'user_id' => $user->id,
                    'caller_id' => $call->caller_id,
                    'audio_id' => $call->audio_id,
                    'title' => 'Quick IVR - ' . ($call->phone_number ?? 'Call'),
                    'type' => 'order_confirm',
                    'audio_mode' => 'upload',
                    'key_actions' => [
                        [
                            'key' => '1',
                            'label' => $input['key_1_label'] ?? 'Order Confirmed / Agree',
                            'forward_to' => !empty($input['key_1_forward']) ? $input['key_1_forward'] : null,
                        ],
                        [
                            'key' => '2',
                            'label' => $input['key_2_label'] ?? 'Order Cancelled / Disagree',
                            'forward_to' => null,
                        ],
                    ],
                    'webhook_url' => $input['webhook_url'] ?? null,
                    'timeout_seconds' => 8,
                    'status' => 'processing',
                    'total_calls' => 1,
                    'completed_calls' => 0,
                ]);

                $call->updateQuietly([
                    'ivr_campaign_id' => $campaign->id,
                ]);
            }

            return $call->refresh();
        });

        // Instant dispatch for immediate (non-future-scheduled) calls
        if (empty($call->scheduled_at) || $call->scheduled_at <= now()) {
            try {
                \Illuminate\Support\Facades\Artisan::call('calls:dispatch');
            } catch (\Throwable) {
                // If anything goes wrong, background scheduler will dispatch it
            }
        }

        return $call;
    }
}
