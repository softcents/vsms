<?php

declare(strict_types=1);

namespace App\Actions;

use App\Enums\DepositStatus;
use App\Models\Deposit;
use App\Support\Payment\Data\PaymentResponse;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\DB;
use Throwable;

final readonly class CompleteDeposit
{
    public function __construct(
        private CreditBalance $creditBalance,
    ) {}

    /**
     * Returns true if the deposit was completed by this call,
     * false if already completed or not applicable.
     *
     * @throws Throwable
     */
    public function handle(string $gateway, PaymentResponse $response): bool
    {
        return DB::transaction(function () use ($gateway, $response) {
            $deposit = Deposit::query()
                ->wherePaymentMethod($gateway)
                ->whereTransactionId($response->gatewayPaymentId)
                ->lockForUpdate()
                ->first();

            if (! $deposit) {
                return false;
            }

            if ($deposit->status === DepositStatus::Completed) {
                return false;
            }

            if (! $response->successful) {
                return false;
            }

            $existingMeta = is_array($deposit->meta) ? $deposit->meta : [];
            $deposit->update([
                'status' => DepositStatus::Completed,
                'paid_at' => now(),
                'meta' => array_merge($existingMeta, $response->raw ?? []),
            ]);

            $this->creditBalance->handle(
                user: $deposit->user,
                amount: $deposit->amount,
                transactionable: $deposit,
                description: "Deposit of {$deposit->amount} via {$deposit->payment_method->value}"
            );

            DB::afterCommit(function () use ($deposit) {
                app(\App\Services\AffiliateService::class)->processDepositCommission($deposit);

                // Notify customer
                Notification::make()
                    ->icon(Heroicon::OutlinedCurrencyBangladeshi)
                    ->title('Deposit Completed')
                    ->body("Your deposit of {$deposit->amount} has been completed.")
                    ->sendToDatabase($deposit->user);

                // If payment was collected by a reseller merchant, notify the reseller
                if ($deposit->sp_id && $sp = $deposit->sp) {
                    Notification::make()
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->title('Customer Payment Received!')
                        ->body("Client {$deposit->user->name} deposited ৳{$deposit->amount} into your PipraPay merchant account.")
                        ->success()
                        ->sendToDatabase($sp);
                }
            });

            return true;
        }, attempts: 3);
    }
}
