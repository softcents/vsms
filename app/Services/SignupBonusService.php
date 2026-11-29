<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\TransactionType;
use App\Enums\UserType;
use App\Models\Transaction;
use App\Models\User;
use App\Settings\SignupBonusSetting;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;

final class SignupBonusService
{
    public function grant(User $user): ?Transaction
    {
        $settings = app(SignupBonusSetting::class);

        if (! $settings->enabled) {
            return null;
        }

        $amount = round((float) $settings->amount, 4);

        // Only direct customer accounts get the bonus. Resellers, sub-resellers
        // and customers created by a reseller (parent_id set) are excluded.
        if ($amount <= 0 || $user->type !== UserType::User || $user->parent_id !== null) {
            return null;
        }

        if ($user->signup_bonus_granted_at !== null) {
            return null;
        }

        $now = CarbonImmutable::now();

        if (! $this->insideOfferWindow($settings, $now)) {
            return null;
        }

        $validityDays = (int) $settings->validity_days;

        return DB::transaction(function () use ($user, $amount, $validityDays, $now): ?Transaction {
            $lockedUser = User::query()->whereKey($user->getKey())->lockForUpdate()->first();

            if (! $lockedUser instanceof User || $lockedUser->signup_bonus_granted_at !== null) {
                return null;
            }

            $balanceBefore = (float) $lockedUser->balance;
            $balanceAfter = round($balanceBefore + $amount, 4);

            $lockedUser->forceFill([
                'balance' => $balanceAfter,
                'signup_bonus_amount' => $amount,
                'signup_bonus_granted_at' => $now,
                'signup_bonus_expires_at' => $validityDays > 0 ? $now->addDays($validityDays) : null,
                'signup_bonus_expired_at' => null,
            ])->save();

            return $lockedUser->transactions()->create([
                'user_id' => $lockedUser->id,
                'type' => TransactionType::Credit,
                'currency' => 'BDT',
                'amount' => $amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'description' => 'Signup bonus',
            ]);
        });
    }

    private function insideOfferWindow(SignupBonusSetting $settings, CarbonImmutable $now): bool
    {
        if ($settings->starts_at !== null && $settings->starts_at !== ''
            && $now->lt(CarbonImmutable::parse($settings->starts_at)->startOfDay())) {
            return false;
        }

        if ($settings->ends_at !== null && $settings->ends_at !== ''
            && $now->gt(CarbonImmutable::parse($settings->ends_at)->endOfDay())) {
            return false;
        }

        return true;
    }
}
