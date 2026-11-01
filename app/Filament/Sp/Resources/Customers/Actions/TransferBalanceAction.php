<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Customers\Actions;

use App\Enums\DepositPaymentMethod;
use App\Enums\DepositStatus;
use App\Enums\TransactionType;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Number;
use LaraZeus\Tabler\Tabler;

final class TransferBalanceAction
{
    public static function make(): Action
    {
        return Action::make('transfer_balance')
            ->icon(Tabler::Transfer)
            ->label('Recharge Client')
            ->color('success')
            ->modalWidth(Width::Medium)
            ->modalHeading(fn (?User $record = null) => 'Recharge ' . ($record?->name ?? 'Client') . '\'s Balance')
            ->modalDescription(function (?User $record = null) {
                $spBalance = auth()->user()->balance;
                return "Your available wallet balance is ".Number::currency($spBalance, 'BDT').". Client current balance is ".Number::currency((float) ($record?->balance ?? 0), 'BDT').".";
            })
            ->schema([
                TextInput::make('amount')
                    ->prefix('BDT')
                    ->label('Amount to Transfer')
                    ->placeholder('Enter amount in BDT')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(fn () => (float) auth()->user()->balance)
                    ->required()
                    ->helperText(fn () => "Maximum transferable: ".Number::currency(auth()->user()->balance, 'BDT')),
            ])
            ->action(function (array $data, User $record) {
                $amount = (float) $data['amount'];
                $sp = auth()->user();

                if ($amount <= 0) {
                    Notification::make()->title('Invalid amount')->danger()->send();
                    return;
                }

                if (!$sp->hasEnoughBalance($amount)) {
                    Notification::make()
                        ->title('Insufficient Balance')
                        ->body('You do not have enough wallet balance to transfer this amount.')
                        ->danger()
                        ->send();
                    return;
                }

                DB::transaction(function () use ($sp, $record, $amount) {
                    $lockedSp = User::whereKey($sp->id)->lockForUpdate()->firstOrFail();
                    $lockedCustomer = User::whereKey($record->id)->lockForUpdate()->firstOrFail();

                    $spBefore = (float) $lockedSp->balance;
                    $custBefore = (float) $lockedCustomer->balance;

                    // Deduct from SP
                    $lockedSp->decrement('balance', $amount);
                    $spAfter = $spBefore - $amount;

                    // Add to Customer
                    $lockedCustomer->increment('balance', $amount);
                    $custAfter = $custBefore + $amount;

                    // SP Transaction (Debit)
                    $lockedSp->transactions()->create([
                        'type' => TransactionType::Debit,
                        'amount' => $amount,
                        'balance_before' => $spBefore,
                        'balance_after' => $spAfter,
                        'currency' => 'BDT',
                        'description' => "Balance transfer to client #{$lockedCustomer->id} ({$lockedCustomer->name})",
                    ]);

                    // Customer Transaction (Credit)
                    $lockedCustomer->transactions()->create([
                        'type' => TransactionType::Credit,
                        'amount' => $amount,
                        'balance_before' => $custBefore,
                        'balance_after' => $custAfter,
                        'currency' => 'BDT',
                        'description' => "Wallet recharge by Service Provider #{$lockedSp->id} ({$lockedSp->name})",
                    ]);

                    // Deposit record for customer
                    $lockedCustomer->deposits()->create([
                        'amount' => $amount,
                        'currency' => 'BDT',
                        'payment_method' => DepositPaymentMethod::Manual,
                        'status' => DepositStatus::Completed,
                    ]);
                });

                Notification::make()
                    ->title('Recharge Successful!')
                    ->body("Successfully transferred ".Number::currency($amount, 'BDT')." to {$record->name}.")
                    ->success()
                    ->send();

                Notification::make()
                    ->title('Wallet Recharged')
                    ->body("Your wallet has been recharged with ".Number::currency($amount, 'BDT')." by your Service Provider.")
                    ->success()
                    ->sendToDatabase($record);
            });
    }
}
