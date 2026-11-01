<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Calling\IvrCampaigns\Tables;

use App\Models\IvrCampaign;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

final class IvrCampaignsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->poll('5s')
            ->defaultSort('id', direction: 'desc')
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->width(0)
                    ->alignCenter(),

                TextColumn::make('user.name')
                    ->label('Client')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('title')
                    ->label('Title')
                    ->searchable()
                    ->weight('bold')
                    ->limit(25),

                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => match ($state) {
                        'order_confirm' => 'Order Confirm',
                        'survey' => 'Survey / Rating',
                        default => ucfirst($state),
                    })
                    ->color(fn (string $state) => match ($state) {
                        'order_confirm' => 'success',
                        'survey' => 'info',
                        default => 'warning',
                    }),

                TextColumn::make('audio_mode')
                    ->label('Voice Mode')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => $state === 'prompt' ? 'AI Voice (TTS)' : 'Audio File')
                    ->color(fn (string $state) => $state === 'prompt' ? 'primary' : 'gray'),

                TextColumn::make('caller.caller_number')
                    ->label('Caller ID')
                    ->placeholder('-'),

                TextColumn::make('total_calls')
                    ->label('Total Calls')
                    ->numeric()
                    ->alignCenter(),

                TextColumn::make('completed_calls')
                    ->label('Completed')
                    ->numeric()
                    ->alignCenter()
                    ->color('success'),

                TextColumn::make('calls_with_dtmf_count')
                    ->label('Responses')
                    ->state(fn (IvrCampaign $record) => $record->calls()->withoutGlobalScopes()->whereNotNull('dtmf_digit')->count())
                    ->badge()
                    ->color('info')
                    ->alignCenter(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'completed' => 'success',
                        'processing' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime()
                    ->sortable(),
            ])
            ->recordActions([
                ActionGroup::make([
                    ViewAction::make(),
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
