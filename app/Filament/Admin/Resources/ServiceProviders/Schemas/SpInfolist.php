<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\ServiceProviders\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

final class SpInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('SP Details')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('id')->label('User ID')->prefix('#')->badge()->color('gray')->copyable(),
                        TextEntry::make('username')->label('User Name (Identity)')->prefix('@')->badge()->color('primary')->copyable(),
                        TextEntry::make('type')->label('Reseller Role')->badge(),
                        TextEntry::make('name')->label('Full Name'),
                        TextEntry::make('company_name')->label('Company'),
                        TextEntry::make('email')->label('Email'),
                        TextEntry::make('phone')->label('Phone'),
                        TextEntry::make('balance')->label('Wallet Balance')->money('BDT'),
                        TextEntry::make('status')->badge(),
                        TextEntry::make('customers_count')->label('Total Customers')->state(fn ($record) => $record->customers()->count()),
                        TextEntry::make('pulse_rate')->label('Pulse Rate')->money('BDT'),
                        TextEntry::make('pulse_duration')->label('Pulse Duration')->suffix(' seconds'),
                        TextEntry::make('created_at')->label('Joined At')->dateTime(),
                    ]),
            ]);
    }
}
