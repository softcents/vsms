<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Calling\Calls;

use App\Models\Call;
use App\Models\Scopes\OwnedByAuthUser;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use LaraZeus\Tabler\Tabler;

use UnitEnum;

final class CallResource extends Resource
{
    protected static ?string $model = Call::class;

    protected static ?string $navigationLabel = 'Customer Calls';

    protected static string|BackedEnum|null $navigationIcon = Tabler::PhoneCall;

    protected static string|UnitEnum|null $navigationGroup = 'Voice & SIP';

    protected static ?int $navigationSort = 2;

    public static function table(Table $table): Table
    {
        return $table
            ->poll('10s')
            ->defaultSort('created_at', direction: 'desc')
            ->columns([
                TextColumn::make('id')->label('ID')->sortable(),
                TextColumn::make('user.username')
                    ->label('Customer (User Name)')
                    ->prefix('@')
                    ->badge()
                    ->color('primary')
                    ->description(fn ($record) => ($record->user?->name ?? '') . ' • #' . $record->user_id)
                    ->searchable(['username', 'name', 'id'])
                    ->sortable(),
                TextColumn::make('phone_number')->label('Recipient')->searchable(),
                TextColumn::make('duration')->label('Duration (s)')->suffix('s')->sortable(),
                TextColumn::make('cost')->label('Cost')->money('BDT')->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (Call $record): string => match ($record->status) {
                        \App\Enums\CallStatus::Completed => 'success',
                        \App\Enums\CallStatus::Failed => 'danger',
                        \App\Enums\CallStatus::Processing => match ($record->hangup_cause) {
                            'RECEIVED' => 'success',
                            'RINGING' => 'warning',
                            default => 'info',
                        },
                        \App\Enums\CallStatus::Initiated => 'info',
                        \App\Enums\CallStatus::Pending => 'gray',
                        default => 'gray',
                    })
                    ->icon(fn (Call $record): ?Tabler => match ($record->status) {
                        \App\Enums\CallStatus::Completed => Tabler::CircleCheck,
                        \App\Enums\CallStatus::Failed => Tabler::CircleX,
                        \App\Enums\CallStatus::Processing => match ($record->hangup_cause) {
                            'RECEIVED' => Tabler::PhoneCheck,
                            'RINGING' => Tabler::BellRinging,
                            default => Tabler::PhoneCalling,
                        },
                        \App\Enums\CallStatus::Initiated => Tabler::PlayerPlay,
                        \App\Enums\CallStatus::Pending => Tabler::Clock,
                        default => Tabler::Clock,
                    })
                    ->formatStateUsing(fn (Call $record): string => match ($record->status) {
                        \App\Enums\CallStatus::Pending => 'Pending',
                        \App\Enums\CallStatus::Initiated => 'Processing',
                        \App\Enums\CallStatus::Processing => match ($record->hangup_cause) {
                            'RECEIVED' => 'Received',
                            'RINGING' => 'Ringing',
                            default => 'Processing',
                        },
                        \App\Enums\CallStatus::Completed => 'Completed',
                        \App\Enums\CallStatus::Failed => match ($record->hangup_cause) {
                            'USER_BUSY' => 'Failed: User Busy',
                            'NO_ANSWER' => 'Failed: No Answer',
                            'CALL_REJECTED' => 'Failed: Carrier Rejected',
                            'UNALLOCATED_NUMBER' => 'Failed: Invalid Number',
                            'SUBSCRIBER_ABSENT' => 'Failed: Switched Off',
                            'GATEWAY_TIMEOUT', 'RECOVERY_ON_TIMER_EXPIRE' => 'Failed: Gateway Timeout (No Ring)',
                            'ORIGINATOR_CANCEL' => 'Failed: Cancelled',
                            'GATEWAY_DOWN' => 'Failed: Trunk Offline',
                            default => $record->hangup_cause ? 'Failed: ' . str_replace('_', ' ', ucwords(strtolower($record->hangup_cause), '_')) : 'Failed',
                        },
                        default => $record->status->getLabel(),
                    })
                    ->description(fn (Call $record): ?string => match ($record->status) {
                        \App\Enums\CallStatus::Processing => match ($record->hangup_cause) {
                            'RECEIVED' => 'In call',
                            'RINGING' => 'Phone ringing',
                            default => 'Dialing',
                        },
                        \App\Enums\CallStatus::Failed => match ($record->hangup_cause) {
                            'USER_BUSY' => 'Recipient is busy or rejected',
                            'NO_ANSWER' => 'No answer from recipient',
                            'CALL_REJECTED' => 'Carrier rejected call',
                            'UNALLOCATED_NUMBER' => 'Invalid or unallocated number',
                            'SUBSCRIBER_ABSENT' => 'Phone is switched off or unreachable',
                            'GATEWAY_TIMEOUT', 'RECOVERY_ON_TIMER_EXPIRE' => 'Gateway timed out (Phone did not ring)',
                            'GATEWAY_DOWN' => 'Carrier trunk is offline',
                            default => $record->hangup_cause ? str_replace('_', ' ', ucwords(strtolower($record->hangup_cause), '_')) : null,
                        },
                        default => null,
                    }),
                TextColumn::make('hangup_cause')
                    ->label('Failure / SIP Reason')
                    ->badge()
                    ->color(fn (?string $state, Call $record): string => match ($record->status) {
                        \App\Enums\CallStatus::Completed => 'success',
                        \App\Enums\CallStatus::Failed => 'danger',
                        \App\Enums\CallStatus::Processing => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state, Call $record): string => match ($record->status) {
                        \App\Enums\CallStatus::Failed => match ($state) {
                            'USER_BUSY' => 'User Busy',
                            'NO_ANSWER' => 'No Answer',
                            'CALL_REJECTED' => 'Carrier Rejected',
                            'UNALLOCATED_NUMBER' => 'Invalid Number',
                            'SUBSCRIBER_ABSENT' => 'Switched Off',
                            'GATEWAY_TIMEOUT', 'RECOVERY_ON_TIMER_EXPIRE' => 'Gateway Timeout (No Ring)',
                            'ORIGINATOR_CANCEL' => 'Cancelled',
                            'GATEWAY_DOWN' => 'Trunk Offline',
                            default => $state ? str_replace('_', ' ', ucwords(strtolower($state), '_')) : 'Call Failed',
                        },
                        \App\Enums\CallStatus::Completed => match ($state) {
                            'NORMAL_CLEARING' => 'Normal Hangup',
                            default => $state ?: 'Normal Hangup',
                        },
                        \App\Enums\CallStatus::Processing => match ($state) {
                            'RINGING' => 'Ringing',
                            'RECEIVED' => 'Received (In Call)',
                            default => 'Dialing...',
                        },
                        default => '-',
                    })
                    ->placeholder('-'),
                TextColumn::make('created_at')->label('Time')->dateTime()->sortable(),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCalls::route('/'),
            'view' => Pages\ViewCall::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $customerIds = auth()->user()->customers()->pluck('id');

        return parent::getEloquentQuery()
            ->withoutGlobalScope(OwnedByAuthUser::class)
            ->whereIn('user_id', $customerIds);
    }
}
