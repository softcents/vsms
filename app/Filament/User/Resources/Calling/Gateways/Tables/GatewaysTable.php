<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\Gateways\Tables;

use App\Models\Gateway;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use LaraZeus\Tabler\Tabler;

final class GatewaysTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', direction: 'desc')
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Gateway Name')
                    ->searchable()
                    ->weight('bold')
                    ->copyable()
                    ->icon(Tabler::Router),

                TextColumn::make('proxy')
                    ->label('Endpoint / Host')
                    ->formatStateUsing(fn (Gateway $record) => "{$record->proxy}:{$record->port}")
                    ->searchable()
                    ->badge()
                    ->color('info'),

                TextColumn::make('from_user')
                    ->label('Caller ID')
                    ->default('-')
                    ->badge()
                    ->color('primary'),

                TextColumn::make('is_online')
                    ->label('SIP Status')
                    ->badge()
                    ->formatStateUsing(function (Gateway $record) {
                        if (! $record->enabled) {
                            return 'Disabled';
                        }

                        return $record->is_online ? 'ONLINE' : 'OFFLINE';
                    })
                    ->description(fn (Gateway $record) => 'SIP Reg'.($record->ping_time && $record->ping_time !== 'Active' ? " ({$record->ping_time})" : ''))
                    ->color(function (Gateway $record) {
                        if (! $record->enabled) {
                            return 'gray';
                        }

                        return $record->is_online ? 'success' : 'danger';
                    })
                    ->icon(fn (Gateway $record) => $record->is_online ? Tabler::ActivityHeartbeat : Tabler::PlugConnectedX)
                    ->sortable(),

                ToggleColumn::make('enabled')
                    ->label('Active')
                    ->sortable(),

                TextColumn::make('last_checked_at')
                    ->label('Last Checked')
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Action::make('add_caller_id')
                    ->label('Add Caller ID')
                    ->icon(Tabler::IdBadge)
                    ->color('primary')
                    ->modalWidth(Width::Medium)
                    ->modalHeading(fn (Gateway $record): string => "Add Caller ID for SIP [{$record->name}]")
                    ->modalDescription('Add a Caller ID number that will dial out using this SIP Gateway.')
                    ->schema([
                        \Filament\Forms\Components\TextInput::make('caller_number')
                            ->label('Caller ID (Phone Number)')
                            ->placeholder('e.g. 09617777121')
                            ->default(fn (Gateway $record) => $record->from_user)
                            ->required(),
                        \Filament\Forms\Components\TextInput::make('caller_name')
                            ->label('Display Name')
                            ->placeholder('e.g. My Company')
                            ->default(fn () => auth()->user()?->company_name ?: auth()->user()?->name)
                            ->required(),
                        \Filament\Forms\Components\TextInput::make('max_concurrency')
                            ->label('Max Concurrent Channels')
                            ->numeric()
                            ->default(1)
                            ->required(),
                    ])
                    ->action(function (array $data, Gateway $record): void {
                        $caller = \App\Models\Caller::firstOrCreate(
                            [
                                'caller_number' => mb_trim((string) $data['caller_number']),
                                'trunk_name' => $record->name,
                            ],
                            [
                                'server_id' => \App\Models\Server::first()?->id ?? 69,
                                'caller_name' => mb_trim((string) $data['caller_name']),
                                'is_online' => true,
                                'enabled' => true,
                                'max_concurrency' => (int) ($data['max_concurrency'] ?? 1),
                            ]
                        );

                        if (auth()->check()) {
                            $caller->users()->syncWithoutDetaching([auth()->id()]);
                        }

                        Notification::make()
                            ->title('Caller ID Added!')
                            ->body("Caller ID {$caller->caller_number} is now linked to your SIP Gateway [{$record->name}].")
                            ->success()
                            ->send();
                    }),
                Action::make('ping_sip')
                    ->label('Ping / Test')
                    ->icon(Tabler::ActivityHeartbeat)
                    ->color('success')
                    ->action(function (Gateway $record) {
                        $res = $record->checkOnlineStatus(true);

                        if ($res['is_online']) {
                            Notification::make()
                                ->title('SIP Gateway ONLINE (UP)')
                                ->body("Gateway [{$record->name}] is live. State: {$res['state']} | Ping: {$res['ping']}")
                                ->success()
                                ->send();
                        } else {
                            Notification::make()
                                ->title('SIP Gateway OFFLINE (DOWN)')
                                ->body("Gateway [{$record->name}] is unreachable. State: {$res['state']}")
                                ->danger()
                                ->send();
                        }
                    }),

                Action::make('view_log')
                    ->label('Log')
                    ->tooltip('View connection logs & reason if offline')
                    ->icon(Tabler::Terminal2)
                    ->color(fn (Gateway $record) => $record->is_online ? 'gray' : 'danger')
                    ->modalHeading(fn (Gateway $record) => "SIP Trunk Diagnostics: {$record->name}")
                    ->modalDescription(fn (Gateway $record) => 'Real-time gateway state, error cause diagnosis, and connection logs.')
                    ->modalWidth(Width::FourExtraLarge)
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close')
                    ->modalContent(function (Gateway $record) {
                        $diag = $record->getOfflineReasonAndLogs();

                        return view('filament.modals.gateway-logs', [
                            'gateway' => $record,
                            'diag' => $diag,
                        ]);
                    }),

                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make(),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
