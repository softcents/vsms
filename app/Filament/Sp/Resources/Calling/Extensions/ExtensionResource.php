<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Calling\Extensions;

use App\Models\Caller;
use App\Models\SipAccount;
use App\Models\User;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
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

    protected static string|UnitEnum|null $navigationGroup = 'Voice & SIP';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'sip_username';

    protected static ?string $modelLabel = 'SIP Extension';

    protected static ?string $pluralModelLabel = 'SIP Extensions';

    public static function getEloquentQuery(): Builder
    {
        $allowedIds = Auth::user()->customers()->pluck('id')->push(Auth::id());

        return parent::getEloquentQuery()
            ->whereIn('user_id', $allowedIds);
    }

    public static function form(Schema $schema): Schema
    {
        $sp = Auth::user();
        $defaultDomain = $sp?->custom_domain
            ?: ($sp?->username ? $sp->username . '-voicesms.whiteinfobd.com' : 'voicesms.whiteinfobd.com');

        return $schema
            ->components([
                Section::make('1. Client & Extension Identity')
                    ->description('Assign this extension to yourself or one of your customers with an isolated domain realm.')
                    ->icon(Tabler::IdBadge)
                    ->columns(2)
                    ->schema([
                        Select::make('user_id')
                            ->label('Assigned Customer / User')
                            ->options(function () {
                                $users = Auth::user()->customers()->select('id', 'name', 'username')->get();
                                $list = [Auth::id() => Auth::user()->name . ' (Reseller / Self)'];
                                foreach ($users as $u) {
                                    $list[$u->id] = "{$u->name} (@{$u->username})";
                                }
                                return $list;
                            })
                            ->default(Auth::id())
                            ->required()
                            ->searchable()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                $u = User::find($state);
                                if ($u) {
                                    $set('sip_domain', $u->custom_domain ?: ($u->username . '-voicesms.whiteinfobd.com'));
                                    if (!empty($u->phone)) {
                                        $set('forward_mobile', $u->phone);
                                    }
                                }
                            }),

                        TextInput::make('sip_username')
                            ->label('Extension Number / User ID')
                            ->placeholder('e.g. 1001 or agent1')
                            ->required()
                            ->maxLength(64)
                            ->alphaDash()
                            ->helperText('Unique extension ID under this domain.'),

                        TextInput::make('sip_domain')
                            ->label('Domain / Realm')
                            ->default($defaultDomain)
                            ->readOnly()
                            ->helperText('Multi-tenant domain realm for this client.'),

                        TextInput::make('sip_password')
                            ->label('SIP Secret / Password')
                            ->password()
                            ->revealable()
                            ->required()
                            ->default(fn () => 'Ext@' . rand(100000, 999999)),

                        Select::make('caller_id')
                            ->label('Outbound CLI / Caller ID')
                            ->relationship(
                                'caller',
                                'caller_number',
                                fn (Builder $query) => $query->where('enabled', true)->whereHas('users', function (Builder $q) {
                                    $allowedUserIds = Auth::user()?->customers()->pluck('id')->push(Auth::id()) ?? collect([Auth::id()]);
                                    $q->whereIn('users.id', $allowedUserIds);
                                })
                            )
                            ->searchable()
                            ->preload()
                            ->placeholder('Select approved caller number'),
                    ]),

                Section::make('2. Failover: Forward to Mobile on Offline')
                    ->description('If softphone is offline, closed, or unanswered, FreeSWITCH forwards the call to this mobile number!')
                    ->icon(Tabler::PhoneOutgoing)
                    ->columns(2)
                    ->schema([
                        TextInput::make('forward_mobile')
                            ->label('Mobile Forwarding Number')
                            ->placeholder('e.g. +8801713252758')
                            ->tel()
                            ->helperText('Calls bridge to this mobile number whenever the extension is OFFLINE or UNANSWERED.'),

                        Toggle::make('forward_on_offline')
                            ->label('Enable Offline Forwarding')
                            ->default(true),

                        Toggle::make('enabled')
                            ->label('Extension Active')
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

                TextColumn::make('user.name')
                    ->label('Owner / Customer')
                    ->description(fn (SipAccount $record) => '@' . ($record->user?->username ?? 'user'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('sip_domain')
                    ->label('Domain Realm')
                    ->badge()
                    ->color('gray')
                    ->searchable(),

                TextColumn::make('caller.caller_number')
                    ->label('CLI')
                    ->placeholder('Default')
                    ->badge()
                    ->color('info'),

                TextColumn::make('forward_mobile')
                    ->label('Offline Forwarding')
                    ->badge()
                    ->icon(Tabler::PhoneOutgoing)
                    ->color('warning')
                    ->placeholder('Disabled')
                    ->formatStateUsing(fn ($state) => $state ? "➔ {$state}" : 'Disabled'),

                IconColumn::make('enabled')
                    ->label('Active')
                    ->boolean(),
            ])
            ->recordActions([
                Action::make('config')
                    ->label('Setup Info')
                    ->icon(Tabler::InfoCircle)
                    ->color('info')
                    ->modalHeading(fn (SipAccount $record) => "Softphone Setup: {$record->sip_username}@{$record->sip_domain}")
                    ->modalDescription('Softphone configuration details:')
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
