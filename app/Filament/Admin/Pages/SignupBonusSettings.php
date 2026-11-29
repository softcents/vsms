<?php

declare(strict_types=1);

namespace App\Filament\Admin\Pages;

use App\Enums\AdminNavigationGroup;
use App\Settings\SignupBonusSetting;
use BackedEnum;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class SignupBonusSettings extends SettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Tabler::Gift;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::Finance;

    protected static string $settings = SignupBonusSetting::class;

    protected static ?string $navigationLabel = 'Signup Bonus Offer';

    protected static ?string $title = 'Signup Bonus Offer';

    protected static ?int $navigationSort = 9;

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Signup bonus offer')
                    ->description('Every new direct customer account opened while the offer is running gets this bonus added to its balance automatically. Reseller, sub-reseller accounts and customers created by a reseller do not get it.')
                    ->schema([
                        Toggle::make('enabled')
                            ->label('Offer enabled')
                            ->helperText('Turn off to stop giving the bonus immediately.'),
                        TextInput::make('amount')
                            ->label('Bonus amount')
                            ->prefix('BDT')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01)
                            ->required()
                            ->helperText('Amount added to the balance of each new customer.'),
                        DatePicker::make('starts_at')
                            ->label('Offer starts on')
                            ->helperText('Leave empty to start right away.'),
                        DatePicker::make('ends_at')
                            ->label('Offer ends on')
                            ->helperText('Leave empty to keep the offer running until you turn it off.'),
                        TextInput::make('validity_days')
                            ->label('Bonus validity')
                            ->suffix('days')
                            ->numeric()
                            ->minValue(0)
                            ->step(1)
                            ->required()
                            ->helperText('0 = the bonus never expires. Otherwise the unused part of the bonus is removed after this many days.'),
                    ]),
            ]);
    }
}
