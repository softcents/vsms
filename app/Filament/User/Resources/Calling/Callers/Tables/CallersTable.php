<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\Callers\Tables;

use App\Models\Caller;
use App\Models\Gateway;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use LaraZeus\Tabler\Tabler;

final class CallersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', direction: 'desc')
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('caller_number')
                    ->label('Caller ID (Number)')
                    ->searchable()
                    ->weight('bold')
                    ->copyable()
                    ->icon(Tabler::PhoneCall)
                    ->color('primary'),

                TextColumn::make('caller_name')
                    ->label('Display Name')
                    ->searchable(),

                TextColumn::make('trunk_name')
                    ->label('Assigned Gateway')
                    ->badge()
                    ->color('info')
                    ->default('Default Gateway'),

                TextColumn::make('is_online')
                    ->label('SIP Status')
                    ->badge()
                    ->formatStateUsing(function (Caller $record) {
                        if (!$record->enabled) {
                            return 'Disabled';
                        }

                        $gw = Gateway::where('name', $record->trunk_name)->first();
                        if ($gw && $gw->is_online) {
                            return 'ONLINE';
                        }

                        return $record->enabled ? 'READY' : 'OFFLINE';
                    })
                    ->color(function (Caller $record) {
                        if (!$record->enabled) {
                            return 'gray';
                        }

                        $gw = Gateway::where('name', $record->trunk_name)->first();
                        return ($gw && $gw->is_online) ? 'success' : 'warning';
                    })
                    ->icon(function (Caller $record) {
                        $gw = Gateway::where('name', $record->trunk_name)->first();
                        return ($gw && $gw->is_online) ? Tabler::ActivityHeartbeat : Tabler::PhoneCheck;
                    }),

                TextColumn::make('max_concurrency')
                    ->label('Channels')
                    ->badge()
                    ->alignCenter()
                    ->color('warning'),

                ToggleColumn::make('enabled')
                    ->label('Active')
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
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
