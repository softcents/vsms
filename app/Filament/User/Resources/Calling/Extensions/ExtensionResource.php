<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\Extensions;

use App\Enums\UserNavigationGroup;
use App\Models\Caller;
use App\Models\SipAccount;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class ExtensionResource extends Resource
{
    protected static ?string $model = SipAccount::class;

    protected static ?string $navigationLabel = 'SIP Extensions';

    protected static string|BackedEnum|null $navigationIcon = Tabler::PhoneCall;

    protected static string|UnitEnum|null $navigationGroup = UserNavigationGroup::Sip;

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'sip_username';

    protected static ?string $modelLabel = 'SIP Extension';

    protected static ?string $pluralModelLabel = 'SIP Extensions';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('user_id', Auth::id());
    }

    public static function form(Schema $schema): Schema
    {
        $user = Auth::user();
        $defaultDomain = $user?->custom_domain
            ?: ($user?->username ? $user->username . '-voicesms.whiteinfobd.com' : 'voicesms.whiteinfobd.com');

        return $schema
            ->components([
                Section::make('1. Extension Identity & Softphone Credentials')
                    ->description('Configure your SIP extension for WebRTC, Zoiper, MicroSIP, or IP Phone.')
                    ->icon(Tabler::IdBadge)
                    ->columns(2)
                    ->schema([
                        TextInput::make('sip_username')
                            ->label('Extension Number / User ID')
                            ->placeholder('e.g. 1001 or agent1')
                            ->required()
                            ->maxLength(64)
                            ->alphaDash()
                            ->helperText('Unique extension ID for this domain.'),

                        TextInput::make('sip_domain')
                            ->label('Domain / Realm')
                            ->default($defaultDomain)
                            ->readOnly()
                            ->helperText('Your unique SIP realm. Different users have isolated domains.'),

                        TextInput::make('sip_password')
                            ->label('SIP Secret / Password')
                            ->password()
                            ->revealable()
                            ->required()
                            ->default(fn () => 'Ext@' . rand(100000, 999999))
                            ->helperText('Password used to register your softphone / device.'),

                        Select::make('caller_id')
                            ->label('Outbound CLI / Caller ID')
                            ->relationship(
                                'caller',
                                'caller_number',
                                fn (Builder $query) => $query->where('enabled', true)->whereHas('users', fn (Builder $q) => $q->where('users.id', Auth::id()))
                            )
                            ->searchable()
                            ->preload()
                            ->placeholder('Select your approved caller number')
                            ->helperText('Calls from this extension will show this caller ID.'),
                    ]),

                Section::make('2. Failover: Forward to Mobile on Offline')
                    ->description('If your softphone is closed, app is killed, or offline, calls instantly forward to your mobile phone!')
                    ->icon(Tabler::PhoneOutgoing)
                    ->columns(2)
                    ->schema([
                        TextInput::make('forward_mobile')
                            ->label('Mobile Forwarding Number')
                            ->placeholder('e.g. +8801713252758 or 01713252758')
                            ->tel()
                            ->default(fn () => Auth::user()?->phone)
                            ->helperText('FreeSWITCH will bridge incoming calls to this mobile number whenever the extension is OFFLINE or UNANSWERED.'),

                        Toggle::make('forward_on_offline')
                            ->label('Enable Offline Forwarding')
                            ->default(true)
                            ->helperText('Toggle on to automatically failover to mobile when unregistered.'),

                        Toggle::make('enabled')
                            ->label('Extension Enabled')
                            ->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sip_username')
                    ->label('Extension')
                    ->badge()
                    ->color('primary')
                    ->icon(Tabler::PhoneCall)
                    ->searchable()
                    ->sortable(),

                TextColumn::make('sip_domain')
                    ->label('Domain Realm')
                    ->badge()
                    ->color('gray')
                    ->searchable(),

                TextColumn::make('caller.caller_number')
                    ->label('Assigned CLI')
                    ->placeholder('System Default')
                    ->badge()
                    ->color('info'),

                TextColumn::make('forward_mobile')
                    ->label('Mobile Forwarding (When Offline)')
                    ->badge()
                    ->icon(Tabler::PhoneOutgoing)
                    ->color('warning')
                    ->placeholder('Not Configured')
                    ->formatStateUsing(fn ($state) => $state ? "➔ {$state}" : 'Disabled'),

                IconColumn::make('enabled')
                    ->label('Status')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Action::make('config')
                    ->label('Setup Info')
                    ->icon(Tabler::InfoCircle)
                    ->color('info')
                    ->modalHeading(fn (SipAccount $record) => "Softphone Setup: {$record->sip_username}@{$record->sip_domain}")
                    ->modalDescription('Enter these credentials into your SIP Phone (Zoiper, MicroSIP, Grandstream):')
                    ->modalContent(fn (SipAccount $record) => view('filament.components.sip-extension-modal', ['extension' => $record]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close'),

                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExtensions::route('/'),
            'create' => Pages\CreateExtension::route('/create'),
            'edit' => Pages\EditExtension::route('/{record}/edit'),
        ];
    }
}
