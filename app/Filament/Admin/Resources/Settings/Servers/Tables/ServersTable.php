<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Settings\Servers\Tables;

use App\Models\Server;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use LaraZeus\Tabler\Tabler;

final class ServersTable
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
                    ->label('Server Name')
                    ->searchable()
                    ->weight('bold'),

                TextColumn::make('server_type')
                    ->label('Engine')
                    ->badge()
                    ->color('success')
                    ->formatStateUsing(fn ($state) => 'Voice Engine (Core)'),

                TextColumn::make('esl_host')
                    ->label('ESL Endpoint')
                    ->formatStateUsing(fn (Server $record) => "{$record->esl_host}:{$record->esl_port}")
                    ->badge()
                    ->color('info')
                    ->icon(Tabler::PlugConnected),

                TextColumn::make('max_concurrency')
                    ->label('Max Channels')
                    ->alignCenter()
                    ->badge()
                    ->color('warning'),

                ToggleColumn::make('enabled')
                    ->label('Active')
                    ->sortable(),

                TextColumn::make('updated_at')
                    ->label('Last Updated')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                Action::make('test_esl')
                    ->label('Test ESL')
                    ->icon(Tabler::ActivityHeartbeat)
                    ->color('success')
                    ->action(function (Server $record) {
                        $res = $record->testEslConnection();

                        if ($res['success']) {
                            Notification::make()
                                ->title('Server Connected!')
                                ->body($res['status'] ?? $res['message'])
                                ->success()
                                ->send();
                        } else {
                            Notification::make()
                                ->title('Connection Failed')
                                ->body($res['message'])
                                ->danger()
                                ->send();
                        }
                    }),

                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
