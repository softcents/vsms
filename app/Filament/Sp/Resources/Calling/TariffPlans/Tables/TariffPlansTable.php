<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Calling\TariffPlans\Tables;

use App\Models\TariffPlan;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

final class TariffPlansTable
{
    public static function configure(Table $table): Table
    {
        $spId = Auth::id();

        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->label('Plan Name')
                    ->searchable()
                    ->weight('bold')
                    ->description(fn (TariffPlan $record) => $record->description ?: ''),

                TextColumn::make('user_id')
                    ->label('Ownership')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state ? 'My Custom Plan' : 'System Template')
                    ->color(fn ($state) => $state ? 'success' : 'primary'),

                TextColumn::make('pulse_duration')
                    ->label('Pulse')
                    ->formatStateUsing(fn ($state) => "{$state}s pulse")
                    ->badge()
                    ->color('gray')
                    ->fontFamily('mono')
                    ->sortable(),

                TextColumn::make('purchase_rate')
                    ->label('Your Base Cost')
                    ->money('BDT')
                    ->fontFamily('mono')
                    ->color('gray'),

                TextColumn::make('selling_rate')
                    ->label('Customer Rate')
                    ->money('BDT')
                    ->fontFamily('mono')
                    ->weight('bold')
                    ->color('primary')
                    ->sortable(),

                TextColumn::make('profit_margin')
                    ->label('Profit / Pulse')
                    ->formatStateUsing(function (TariffPlan $record) {
                        $diff = $record->selling_rate - $record->purchase_rate;
                        $pct = $record->purchase_rate > 0 ? round(($diff / $record->purchase_rate) * 100, 1) : 0;
                        return "+৳" . number_format($diff, 4) . " ({$pct}%)";
                    })
                    ->badge()
                    ->color(fn (TariffPlan $record) => ($record->selling_rate >= $record->purchase_rate) ? 'success' : 'danger')
                    ->fontFamily('mono'),

                TextColumn::make('per_minute_selling_rate')
                    ->label('Rate / Minute')
                    ->formatStateUsing(fn ($state) => "৳" . number_format((float) $state, 2) . "/min")
                    ->fontFamily('mono')
                    ->color('gray'),

                TextColumn::make('users_count')
                    ->counts('users')
                    ->label('Assigned Clients')
                    ->badge()
                    ->color('info')
                    ->fontFamily('mono'),

                IconColumn::make('enabled')
                    ->label('Status')
                    ->boolean(),
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make()
                        ->visible(fn (TariffPlan $record) => $record->user_id === Auth::id()),
                    DeleteAction::make()
                        ->visible(fn (TariffPlan $record) => $record->user_id === Auth::id()),
                ]),
            ]);
    }
}
