<?php

declare(strict_types=1);

namespace App\Services;

use App\Actions\CreditBalance;
use App\Enums\DepositStatus;
use App\Models\AffiliateCommission;
use App\Models\AffiliatePayout;
use App\Models\Deposit;
use App\Models\User;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Throwable;

final class AffiliateService
{
    public const DEFAULT_COMMISSION_RATE = 5.0; // 5% default

    public const MINIMUM_CASHOUT_AMOUNT = 50.0; // BDT 50

    public function __construct(
        private readonly CreditBalance $creditBalance,
    ) {}

    public function resolveReferrer(?string $code): ?User
    {
        if (empty($code)) {
            return null;
        }

        $code = mb_strtoupper(mb_trim($code));

        return User::query()
            ->where('referral_code', $code)
            ->where('is_affiliate_active', true)
            ->first();
    }

    public function processDepositCommission(Deposit $deposit): ?AffiliateCommission
    {
        $statusVal = $deposit->status instanceof DepositStatus ? $deposit->status->value : (string) $deposit->status;
        if ($statusVal !== DepositStatus::Completed->value && $statusVal !== 'completed') {
            return null;
        }

        if ((float) $deposit->amount <= 0) {
            return null;
        }

        // Check if commission already recorded for this deposit
        if (AffiliateCommission::where('deposit_id', $deposit->id)->exists()) {
            return null;
        }

        $customer = $deposit->user;
        if (! $customer || ! $customer->referred_by) {
            return null;
        }

        return DB::transaction(function () use ($deposit, $customer) {
            /** @var User|null $affiliate */
            $affiliate = User::query()
                ->whereKey($customer->referred_by)
                ->lockForUpdate()
                ->first();

            if (! $affiliate || ! $affiliate->is_affiliate_active) {
                return null;
            }

            // Affiliate cannot be the customer themselves
            if ($affiliate->id === $customer->id) {
                return null;
            }

            $rate = (float) ($affiliate->affiliate_commission_rate ?: self::DEFAULT_COMMISSION_RATE);
            $commissionAmount = round((float) $deposit->amount * ($rate / 100), 4);

            if ($commissionAmount <= 0) {
                return null;
            }

            $commission = AffiliateCommission::create([
                'affiliate_id' => $affiliate->id,
                'referred_id' => $customer->id,
                'deposit_id' => $deposit->id,
                'deposit_amount' => $deposit->amount,
                'commission_rate' => $rate,
                'commission_amount' => $commissionAmount,
                'status' => 'approved',
                'notes' => "Commission from {$customer->name} deposit #{$deposit->id}",
            ]);

            $affiliate->increment('affiliate_balance', $commissionAmount);

            // Send notification to the affiliate
            try {
                Notification::make()
                    ->title('Affiliate Commission Earned!')
                    ->body("You earned ৳{$commissionAmount} ({$rate}%) from referred client {$customer->name}'s deposit.")
                    ->success()
                    ->sendToDatabase($affiliate);
            } catch (Throwable) {
                // Ignore notification failure in headless/transaction contexts
            }

            return $commission;
        });
    }

    public function transferToMainBalance(User $user, float $amount): AffiliatePayout
    {
        if ($amount <= 0) {
            throw new InvalidArgumentException('Amount must be greater than zero.');
        }

        return DB::transaction(function () use ($user, $amount) {
            $lockedUser = User::query()
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ((float) $lockedUser->affiliate_balance < $amount) {
                throw new InvalidArgumentException('Insufficient affiliate balance.');
            }

            $lockedUser->decrement('affiliate_balance', $amount);

            $payout = AffiliatePayout::create([
                'user_id' => $lockedUser->id,
                'amount' => $amount,
                'type' => 'transfer_to_balance',
                'account_info' => 'Internal transfer to Main Voice/SMS Balance',
                'status' => 'completed',
                'transaction_reference' => 'AFF-TRF-'.mb_strtoupper(Str::random(8)),
                'admin_notes' => 'Self-transferred to main balance',
                'processed_at' => now(),
            ]);

            $this->creditBalance->handle(
                user: $lockedUser,
                amount: $amount,
                transactionable: $payout,
                description: 'Affiliate commission transferred to voice balance'
            );

            return $payout;
        });
    }

    public function requestCashout(User $user, float $amount, string $method, string $accountInfo): AffiliatePayout
    {
        if ($amount < self::MINIMUM_CASHOUT_AMOUNT) {
            throw new InvalidArgumentException('Minimum withdrawal amount is ৳'.self::MINIMUM_CASHOUT_AMOUNT);
        }

        return DB::transaction(function () use ($user, $amount, $method, $accountInfo) {
            $lockedUser = User::query()
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ((float) $lockedUser->affiliate_balance < $amount) {
                throw new InvalidArgumentException('Insufficient affiliate balance.');
            }

            $lockedUser->decrement('affiliate_balance', $amount);

            $payout = AffiliatePayout::create([
                'user_id' => $lockedUser->id,
                'amount' => $amount,
                'type' => 'withdraw_'.mb_strtolower($method),
                'account_info' => $accountInfo,
                'status' => 'pending',
                'transaction_reference' => 'WDR-'.mb_strtoupper(Str::random(8)),
            ]);

            return $payout;
        });
    }
}
