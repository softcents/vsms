<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\Callers\Schemas;

use App\Models\Gateway;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use LaraZeus\Tabler\Tabler;

final class CallerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Caller ID Information')
                    ->description('Configure your outbound caller identity and routing trunk.')
                    ->icon(Tabler::IdBadge)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('caller_number')
                                    ->label('Caller ID (Phone Number)')
                                    ->placeholder('e.g. 09617777121')
                                    ->required()
                                    ->prefixIcon(Tabler::PhoneCall)
                                    ->helperText('The caller phone number that recipients see on their phones.'),

                                TextInput::make('caller_name')
                                    ->label('Caller Display Name')
                                    ->placeholder('e.g. Softcents Voice')
                                    ->required()
                                    ->prefixIcon(Tabler::User)
                                    ->helperText('Display/Brand name associated with this caller ID.'),
                            ]),

                        Grid::make(2)
                            ->schema([
                                Select::make('trunk_name')
                                    ->label('My SIP Gateway / Trunk')
                                    ->options(function () {
                                        $user = auth()->user();
                                        if (! $user) {
                                            return [];
                                        }

                                        $query = Gateway::query()->where('enabled', true);

                                        if ($user->type === 'admin') {
                                            // Admin sees all gateways
                                        } elseif ($user->type === 'sp') {
                                            $clientIds = \App\Models\User::where('parent_id', $user->id)->pluck('id')->toArray();
                                            $allowedIds = array_merge([$user->id], $clientIds);
                                            $query->whereIn('user_id', $allowedIds);
                                        } else {
                                            $allowedIds = array_filter([$user->id, $user->parent_id]);
                                            $query->whereIn('user_id', $allowedIds);
                                        }

                                        return $query->pluck('name', 'name')->toArray();
                                    })
                                    ->default(function () {
                                        $user = auth()->user();
                                        if (! $user) {
                                            return null;
                                        }

                                        $query = Gateway::query()->where('enabled', true);
                                        if ($user->type === 'sp') {
                                            $clientIds = \App\Models\User::where('parent_id', $user->id)->pluck('id')->toArray();
                                            $allowedIds = array_merge([$user->id], $clientIds);
                                            $query->whereIn('user_id', $allowedIds);
                                        } else {
                                            $allowedIds = array_filter([$user->id, $user->parent_id]);
                                            $query->whereIn('user_id', $allowedIds);
                                        }

                                        return $query->value('name');
                                    })
                                    ->required()
                                    ->searchable()
                                    ->prefixIcon(Tabler::Router)
                                    ->helperText('Select your own SIP Gateway / Trunk (add your SIP Gateway first from SIP Gateways menu).'),

                                TextInput::make('max_concurrency')
                                    ->label('Max Concurrent Channels')
                                    ->numeric()
                                    ->default(1)
                                    ->prefixIcon(Tabler::ChartBar)
                                    ->helperText('Maximum concurrent calls for this caller (0 for unlimited).'),
                            ]),

                        Toggle::make('enabled')
                            ->label('Active / Enabled')
                            ->default(true),
                    ]),
            ]);
    }
}
