<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\Calls\Tables;

use App\Enums\CallInterface;
use App\Enums\CallStatus;
use App\Enums\CallType;
use App\Exceptions\BusinessException;
use App\Filament\Exports\User\CallExporter;
use App\Models\Call;
use Filament\Actions\Action;
use Filament\Actions\ExportAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use LaraZeus\Tabler\Tabler;

final class CallsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->poll('10s')
            ->defaultSort('created_at', direction: 'desc')
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->width(0)
                    ->alignCenter(),
                TextColumn::make('phone_number')
                    ->label('Phone Number')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (Call $record): string => match ($record->status) {
                        CallStatus::Completed => 'success',
                        CallStatus::Failed => 'danger',
                        CallStatus::Processing => match ($record->hangup_cause) {
                            'RECEIVED' => 'success',
                            'RINGING' => 'warning',
                            default => 'info',
                        },
                        CallStatus::Initiated => 'info',
                        CallStatus::Pending => 'gray',
                        default => 'gray',
                    })
                    ->icon(fn (Call $record): ?Tabler => match ($record->status) {
                        CallStatus::Completed => Tabler::CircleCheck,
                        CallStatus::Failed => Tabler::CircleX,
                        CallStatus::Processing => match ($record->hangup_cause) {
                            'RECEIVED' => Tabler::PhoneCheck,
                            'RINGING' => Tabler::BellRinging,
                            default => Tabler::PhoneCalling,
                        },
                        CallStatus::Initiated => Tabler::PlayerPlay,
                        CallStatus::Pending => Tabler::Clock,
                        default => Tabler::Clock,
                    })
                    ->formatStateUsing(fn (Call $record): string => match ($record->status) {
                        CallStatus::Pending => 'Pending',
                        CallStatus::Initiated => 'Processing',
                        CallStatus::Processing => match ($record->hangup_cause) {
                            'RECEIVED' => 'Received',
                            'RINGING' => 'Ringing',
                            default => 'Processing',
                        },
                        CallStatus::Completed => 'Completed',
                        CallStatus::Failed => 'Failed',
                        default => $record->status->getLabel(),
                    })
                    ->description(fn (Call $record): ?string => match ($record->status) {
                        CallStatus::Processing => match ($record->hangup_cause) {
                            'RECEIVED' => 'In call',
                            'RINGING' => 'Phone ringing',
                            default => 'Dialing...',
                        },
                        default => null,
                    }),
                TextColumn::make('type')
                    ->label('Type')
                    ->badge(),
                TextColumn::make('dtmf_digit')
                    ->label('DTMF Key')
                    ->badge()
                    ->color('info')
                    ->placeholder('-')
                    ->formatStateUsing(fn ($record) => $record->dtmf_label ? "{$record->dtmf_digit} ({$record->dtmf_label})" : ($record->dtmf_digit ?? '-')),
                TextColumn::make('interface')
                    ->label('From')
                    ->badge(),
                TextColumn::make('duration')
                    ->label('Duration')
                    ->numeric()
                    ->placeholder('-')
                    ->formatStateUsing(fn (float $state) => secondsToHuman($state))
                    ->sortable(),
                TextColumn::make('cost')
                    ->label('Cost')
                    ->money('BDT', decimalPlaces: 4)
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Sent Time')
                    ->dateTime('d M, Y h:i:s A')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(CallStatus::class)
                    ->searchable(),
                SelectFilter::make('type')
                    ->label('Type')
                    ->options(CallType::class)
                    ->searchable(),
                SelectFilter::make('interface')
                    ->label('Interface')
                    ->options(CallInterface::class)
                    ->multiple()
                    ->searchable(),
            ])
            ->headerActions([
                ExportAction::make()
                    ->label('Export Calls')
                    ->icon(Tabler::Download)
                    ->color('primary')
                    ->exporter(CallExporter::class),
            ])
            ->recordActions([
                Action::make('retry')
                    ->label('Retry')
                    ->icon(Tabler::RepeatOnce)
                    ->color('danger')
                    ->visible(fn (Call $record) => $record->can_retry)
                    ->requiresConfirmation()
                    ->action(function (Call $record): void {
                        try {
                            $record->retry();
                            Notification::make()
                                ->title('Call Queued for Retry')
                                ->body("Call #{$record->id} has been queued for redialing.")
                                ->success()
                                ->send();
                        } catch (BusinessException $e) {
                            Notification::make()
                                ->title('Retry Failed')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
            ]);
    }
}
