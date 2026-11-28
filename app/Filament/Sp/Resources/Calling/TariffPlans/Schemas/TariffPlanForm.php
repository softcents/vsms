<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Calling\TariffPlans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use LaraZeus\Tabler\Tabler;

final class TariffPlanForm
{
    public static function configure(Schema $schema): Schema
    {
        $spPulseRate = (float) (Auth::user()->pulse_rate ?? 0.10);

        return $schema
            ->components([
                Section::make('Reseller Rate Card Details')
                    ->description('Set retail pricing and pulse duration for your customers.')
                    ->icon(Tabler::ReceiptTax)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Tariff Plan Name')
                                    ->placeholder('e.g. Retail Voice 10s')
                                    ->required()
                                    ->prefixIcon(Tabler::Tag)
                                    ->maxLength(100),

                                Select::make('pulse_duration')
                                    ->label('Pulse Duration')
                                    ->options([
                                        1 => '1 Second (Per Second Pulse)',
                                        5 => '5 Seconds Pulse',
                                        10 => '10 Seconds Pulse (Standard)',
                                        15 => '15 Seconds Pulse',
                                        20 => '20 Seconds Pulse',
                                        30 => '30 Seconds Pulse',
                                        60 => '60 Seconds (1 Minute Pulse)',
                                    ])
                                    ->default(10)
                                    ->required()
                                    ->prefixIcon(Tabler::ClockRecord)
                                    ->helperText('Billing unit in seconds.'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                TextInput::make('purchase_rate')
                                    ->label('Your Wholesale Base Cost')
                                    ->numeric()
                                    ->step('0.0001')
                                    ->default($spPulseRate)
                                    ->prefix('BDT')
                                    ->prefixIcon(Tabler::ArrowDownLeft)
                                    ->disabled()
                                    ->dehydrated()
                                    ->helperText("Your fixed carrier cost from Super Admin is BDT {$spPulseRate} per pulse."),

                                TextInput::make('selling_rate')
                                    ->label('Customer Retail Price')
                                    ->placeholder('0.2500')
                                    ->numeric()
                                    ->step('0.0001')
                                    ->default($spPulseRate + 0.05)
                                    ->minValue($spPulseRate)
                                    ->prefix('BDT')
                                    ->prefixIcon(Tabler::ArrowUpRight)
                                    ->required()
                                    ->live(onBlur: true)
                                    ->helperText(function (Get $get) use ($spPulseRate) {
                                        $sell = (float) ($get('selling_rate') ?: 0);
                                        $diff = $sell - $spPulseRate;
                                        $pct = $spPulseRate > 0 ? round(($diff / $spPulseRate) * 100, 1) : 0;
                                        $marginText = $diff >= 0 ? "+BDT {$diff} ({$pct}% profit)" : "Loss: BDT {$diff}";

                                        return "Rate charged to customer. Your Profit Margin: {$marginText}";
                                    }),
                            ]),

                        Textarea::make('description')
                            ->label('Description / Notes')
                            ->placeholder('Optional notes about this rate card...')
                            ->rows(2),

                        Toggle::make('enabled')
                            ->label('Active / Available for Clients')
                            ->default(true),
                    ]),
            ]);
    }
}
