<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Affiliate;

use App\Enums\AdminNavigationGroup;
use App\Filament\Admin\Resources\Affiliate\Pages\ListAffiliatePayouts;
use App\Models\AffiliatePayout;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use LaraZeus\Tabler\Tabler;
use Throwable;
use UnitEnum;

final class AffiliatePayoutResource extends Resource
{
    protected static ?string $model = AffiliatePayout::class;

    protected static ?string $navigationLabel = 'Affiliate Payouts';

    protected static string|BackedEnum|null $navigationIcon = Tabler::Cash;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::Finance;

    protected static ?int $navigationSort = 5;

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', direction: 'desc')
            ->columns([
                TextColumn::make('created_at')
                    ->label('Requested At')
                    ->dateTime('d M Y, h:i A')
                    ->sortable(),
                TextColumn::make('user.username')
                    ->label('Affiliate Partner (User Name)')
                    ->prefix('@')
                    ->badge()
                    ->color('primary')
                    ->searchable(['username', 'name', 'id'])
                    ->description(fn (AffiliatePayout $record) => ($record->user?->name ?? '').' • #'.$record->user_id.' • '.($record->user?->phone ?? ''))
                    ->weight('bold'),
                TextColumn::make('type')
                    ->label('Method')
                    ->badge()
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'transfer_to_balance' => 'Voice Balance',
                        'withdraw_bkash' => 'bKash',
                        'withdraw_nagad' => 'Nagad',
                        'withdraw_rocket' => 'Rocket',
                        'withdraw_bank' => 'Bank Transfer',
                        default => ucfirst(str_replace('withdraw_', '', (string) $state)),
                    })
                    ->color(fn ($state) => match ($state) {
                        'transfer_to_balance' => 'success',
                        'withdraw_bkash' => 'danger',
                        'withdraw_nagad' => 'warning',
                        default => 'info',
                    }),
                TextColumn::make('account_info')
                    ->label('Account / Wallet Info')
                    ->searchable()
                    ->fontFamily('mono')
                    ->wrap(),
                TextColumn::make('amount')
                    ->label('Amount')
                    ->money('BDT')
                    ->sortable()
                    ->weight('bold')
                    ->fontFamily('mono'),
                TextColumn::make('transaction_reference')
                    ->label('TrxID / Reference')
                    ->searchable()
                    ->fontFamily('mono')
                    ->placeholder('-'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'completed' => 'success',
                        'pending' => 'warning',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('admin_notes')
                    ->label('Notes')
                    ->limit(30)
                    ->placeholder('-'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending Review',
                        'completed' => 'Completed',
                        'rejected' => 'Rejected',
                    ]),
                SelectFilter::make('type')
                    ->options([
                        'withdraw_bkash' => 'bKash Cashout',
                        'withdraw_nagad' => 'Nagad Cashout',
                        'withdraw_rocket' => 'Rocket Cashout',
                        'withdraw_bank' => 'Bank Transfer',
                        'transfer_to_balance' => 'Internal Balance Transfer',
                    ]),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('approve_payout')
                        ->label('Approve & Mark Sent')
                        ->icon(Tabler::CircleCheck)
                        ->color('success')
                        ->visible(fn (AffiliatePayout $record) => $record->status === 'pending')
                        ->form([
                            TextInput::make('transaction_reference')
                                ->label('Bank / MFS Transaction ID (TrxID)')
                                ->placeholder('e.g. 9J87K6L5')
                                ->required(),
                            Textarea::make('admin_notes')
                                ->label('Admin Remarks')
                                ->placeholder('Sent via bKash Merchant / Agent...')
                                ->rows(2),
                        ])
                        ->action(function (AffiliatePayout $record, array $data): void {
                            $record->update([
                                'status' => 'completed',
                                'transaction_reference' => mb_trim($data['transaction_reference']),
                                'admin_notes' => mb_trim($data['admin_notes'] ?? ''),
                                'processed_at' => now(),
                            ]);

                            try {
                                Notification::make()
                                    ->title('Payout Sent!')
                                    ->body("Your cashout of ৳{$record->amount} has been processed. TrxID: {$data['transaction_reference']}")
                                    ->success()
                                    ->sendToDatabase($record->user);
                            } catch (Throwable) {
                            }

                            Notification::make()->title('Payout Approved & Marked Sent')->success()->send();
                        }),

                    Action::make('reject_payout')
                        ->label('Reject & Refund Balance')
                        ->icon(Tabler::CircleX)
                        ->color('danger')
                        ->visible(fn (AffiliatePayout $record) => $record->status === 'pending')
                        ->requiresConfirmation()
                        ->modalHeading('Reject Cashout Request & Refund Affiliate')
                        ->modalDescription('Are you sure you want to reject this request? The requested amount will be refunded immediately to the partner\'s affiliate balance.')
                        ->form([
                            Textarea::make('admin_notes')
                                ->label('Reason for Rejection')
                                ->placeholder('e.g. Invalid bKash wallet number, please re-submit...')
                                ->required()
                                ->rows(3),
                        ])
                        ->action(function (AffiliatePayout $record, array $data): void {
                            DB::transaction(function () use ($record, $data) {
                                $record->update([
                                    'status' => 'rejected',
                                    'admin_notes' => mb_trim($data['admin_notes']),
                                    'processed_at' => now(),
                                ]);

                                // Refund amount back to affiliate balance
                                $record->user->increment('affiliate_balance', (float) $record->amount);
                            });

                            try {
                                Notification::make()
                                    ->title('Cashout Request Rejected')
                                    ->body("Your cashout request for ৳{$record->amount} was rejected. Reason: {$data['admin_notes']}. The amount was refunded to your affiliate balance.")
                                    ->danger()
                                    ->sendToDatabase($record->user);
                            } catch (Throwable) {
                            }

                            Notification::make()->title('Payout Rejected & Refunded')->warning()->send();
                        }),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAffiliatePayouts::route('/'),
        ];
    }
}
