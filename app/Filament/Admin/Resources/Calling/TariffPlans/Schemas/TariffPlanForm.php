<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Calling\TariffPlans\Schemas;

use App\Enums\UserType;
use App\Models\TariffPlan;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use LaraZeus\Tabler\Tabler;

final class TariffPlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Tariff Plan Rates & Pulse')
                    ->description('Set purchase rate (carrier cost) and selling rate (customer billing).')
                    ->icon(Tabler::ReceiptTax)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Plan Name')
                                    ->placeholder('e.g. Standard Voice 10s')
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
                                    ->label('Purchase Rate / Cost')
                                    ->placeholder('0.2000')
                                    ->numeric()
                                    ->step('0.0001')
                                    ->default(0.2000)
                                    ->prefix('BDT')
                                    ->prefixIcon(Tabler::ArrowDownLeft)
                                    ->required()
                                    ->live(onBlur: true)
                                    ->helperText('Your buying cost per pulse from carrier (Admin Only - Hidden from customers).'),

                                TextInput::make('selling_rate')
                                    ->label('Selling Rate / Client Rate')
                                    ->placeholder('0.2500')
                                    ->numeric()
                                    ->step('0.0001')
                                    ->default(0.2500)
                                    ->prefix('BDT')
                                    ->prefixIcon(Tabler::ArrowUpRight)
                                    ->required()
                                    ->live(onBlur: true)
                                    ->helperText(function (Get $get) {
                                        $buy = (float) ($get('purchase_rate') ?: 0);
                                        $sell = (float) ($get('selling_rate') ?: 0);
                                        $diff = $sell - $buy;
                                        $pct = $buy > 0 ? round(($diff / $buy) * 100, 1) : 0;
                                        $marginText = $diff >= 0 ? "+BDT {$diff} ({$pct}% profit)" : "Loss: BDT {$diff}";

                                        return "Rate charged to customer. Margin: {$marginText}";
                                    }),
                            ]),

                        Textarea::make('description')
                            ->label('Description / Notes')
                            ->placeholder('Optional notes about this rate card...')
                            ->rows(2),
                    ]),

                Section::make('Availability & Assignment')
                    ->icon(Tabler::Settings)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Toggle::make('is_default')
                                    ->label('Default Tariff Plan')
                                    ->helperText('Automatically assigned to newly registered customers.')
                                    ->default(false),

                                Toggle::make('enabled')
                                    ->label('Active / Enabled')
                                    ->default(true),
                            ]),

                        Select::make('assigned_users')
                            ->label('Assigned Clients / SPs')
                            ->options(fn () => \App\Models\User::whereIn('type', [UserType::User, UserType::Sp, UserType::Ssp])
                                ->get()
                                ->mapWithKeys(fn (\App\Models\User $u) => [$u->id => "{$u->name} ({$u->email}) - ".mb_strtoupper($u->type->value ?? 'USER')])
                                ->toArray())
                            ->default(fn (?TariffPlan $record) => $record?->users()->pluck('id')->toArray() ?? [])
                            ->afterStateHydrated(function (Select $component, ?TariffPlan $record): void {
                                if ($record) {
                                    $component->state($record->users()->pluck('id')->toArray());
                                }
                            })
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->dehydrated(false)
                            ->helperText('Select users who will be billed according to this Tariff Plan.'),
                    ]),
            ]);
    }
}
