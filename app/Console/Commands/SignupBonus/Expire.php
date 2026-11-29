<?php

declare(strict_types=1);

namespace App\Console\Commands\SignupBonus;

use App\Enums\TransactionType;
use App\Enums\UserType;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

#[Signature('signup-bonus:expire')]
#[Description('Remove the unused part of signup bonuses whose validity period has passed')]
final class Expire extends Command
{
    public function handle(): void
    {
        $customers = 0;
        $removed = 0.0;

        User::query()
            ->where('type', UserType::User->value)
            ->where('signup_bonus_amount', '>', 0)
            ->whereNull('signup_bonus_expired_at')
            ->whereNotNull('signup_bonus_expires_at')
            ->where('signup_bonus_expires_at', '<=', now())
            ->chunkById(200, function ($users) use (&$customers, &$removed): void {
                foreach ($users as $user) {
                    $deducted = $this->expireUser($user);

                    if ($deducted === null) {
                        continue;
                    }

                    $customers++;
                    $removed += $deducted;
                }
            });

        $this->info("Expired signup bonus for {$customers} customer(s); removed BDT ".number_format($removed, 2));
    }

    private function expireUser(User $user): ?float
    {
        return DB::transaction(function () use ($user): ?float {
            $lockedUser = User::query()->whereKey($user->getKey())->lockForUpdate()->first();

            if (! $lockedUser instanceof User || $lockedUser->signup_bonus_expired_at !== null) {
                return null;
            }

            $spent = (float) Transaction::query()
                ->where('user_id', $lockedUser->id)
                ->where('type', TransactionType::Debit)
                ->where('created_at', '>=', $lockedUser->signup_bonus_granted_at)
                ->sum('amount');

            $remainingBonus = max(0.0, round((float) $lockedUser->signup_bonus_amount - $spent, 4));
            $balanceBefore = (float) $lockedUser->balance;
            $deducted = round(min($remainingBonus, max(0.0, $balanceBefore)), 4);
            $balanceAfter = round($balanceBefore - $deducted, 4);

            $lockedUser->forceFill([
                'balance' => $balanceAfter,
                'signup_bonus_expired_at' => now(),
            ])->save();

            if ($deducted > 0) {
                $lockedUser->transactions()->create([
                    'user_id' => $lockedUser->id,
                    'type' => TransactionType::Debit,
                    'currency' => 'BDT',
                    'amount' => $deducted,
                    'balance_before' => $balanceBefore,
                    'balance_after' => $balanceAfter,
                    'description' => 'Signup bonus expired (unused amount)',
                ]);
            }

            return $deducted;
        });
    }
}
