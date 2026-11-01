<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Settings\Callers\Schemas;

use App\Enums\UserType;
use App\Models\Gateway;
use App\Models\Server;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

final class CallerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Gateway & Concurrency')
                    ->schema([
                        Select::make('server_id')
                            ->relationship('server', 'name')
                            ->label('Telephony Server')
                            ->default(fn () => Server::first()?->id)
                            ->required()
                            ->searchable()
                            ->selectablePlaceholder(false)
                            ->preload(),
                        Select::make('trunk_name')
                            ->label('SIP Gateway / Trunk Name')
                            ->options(fn () => Gateway::pluck('name', 'name')->toArray())
                            ->default(fn () => Gateway::first()?->name)
                            ->searchable()
                            ->helperText('SIP Gateway used for this Caller ID.')
                            ->required(),
                        TextInput::make('max_concurrency')
                            ->label('Max Concurrency')
                            ->numeric()
                            ->default(0)
                            ->required()
                            ->helperText('Maximum concurrent calls this caller ID can handle (0 for unlimited).'),
                        Toggle::make('enabled')
                            ->label('Enabled')
                            ->default(true)
                            ->required(),
                    ]),
                Section::make('Caller Identity & Assignment')
                    ->schema([
                        TextInput::make('caller_name')
                            ->label('Caller Name')
                            ->placeholder('e.g. White Info BD')
                            ->required(),
                        TextInput::make('caller_number')
                            ->label('Caller Number')
                            ->placeholder('e.g. 09617777121')
                            ->required(),
                        Select::make('users')
                            ->relationship('users', 'name', modifyQueryUsing: function (Builder $query) {
                                return $query->whereIn('type', [UserType::User, UserType::Sp]);
                            })
                            ->label('Assigned Clients / SPs')
                            ->multiple()
                            ->preload()
                            ->searchable()
                            ->helperText('Select which users or SPs are allowed to make calls using this Caller ID.'),
                    ]),
            ]);
    }
}
