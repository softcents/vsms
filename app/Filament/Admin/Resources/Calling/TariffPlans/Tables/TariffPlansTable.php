<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Calling\TariffPlans\Tables;

use App\Models\TariffPlan;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use LaraZeus\Tabler\Tabler;

final class TariffPlansTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('id', direction: 'desc')
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Plan Name')
                    ->searchable()
                    ->weight('bold')
                    ->icon(Tabler::ReceiptTax),

                TextColumn::make('pulse_duration')
                    ->label('Pulse')
                    ->formatStateUsing(fn ($state) => "{$state}s Pulse")
                    ->badge()
                    ->color('warning')
                    ->sortable(),

                TextColumn::make('purchase_rate')
                    ->label('Purchase Rate')
                    ->formatStateUsing(fn ($state) => 'BDT ' . number_format((float) $state, 4))
                    ->description('Carrier Buying Cost')
                    ->badge()
                    ->color('gray')
                    ->sortable(),

                TextColumn::make('selling_rate')
                    ->label('Sale Rate')
                    ->formatStateUsing(fn ($state) => 'BDT ' . number_format((float) $state, 4))
                    ->description('Customer Billing')
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('profit_margin')
                    ->label('Margin / Profit')
                    ->state(function (TariffPlan $record) {
                        $diff = $record->selling_rate - $record->purchase_rate;
                        $pct = $record->purchase_rate > 0 ? round(($diff / $record->purchase_rate) * 100, 1) : 0;
                        return ($diff >= 0 ? '+' : '') . number_format($diff, 4) . " ({$pct}%)";
                    })
                    ->badge()
                    ->color(fn ($state) => str_starts_with($state, '+') ? 'success' : 'danger'),

                TextColumn::make('per_minute_selling_rate')
                    ->label('Sale / Min')
                    ->formatStateUsing(fn ($state) => 'BDT ' . number_format((float) $state, 2) . '/min')
                    ->badge()
                    ->color('primary'),

                TextColumn::make('users_count')
                    ->label('Assigned Users')
                    ->counts('users')
                    ->badge()
                    ->color('gray')
                    ->alignCenter(),

                IconColumn::make('is_default')
                    ->label('Default')
                    ->boolean()
                    ->alignCenter(),

                ToggleColumn::make('enabled')
                    ->label('Active')
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
