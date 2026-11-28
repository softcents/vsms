<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\SubResellers;

use App\Enums\UserAudioType;
use App\Enums\UserStatus;
use App\Enums\UserType;
use App\Filament\Sp\Resources\Customers\Actions\ApprovalAction;
use App\Filament\Sp\Resources\Customers\Actions\ImpersonateAction;
use App\Filament\Sp\Resources\Customers\Actions\TransferBalanceAction;
use App\Filament\Sp\Resources\SubResellers\Pages\CreateSubReseller;
use App\Filament\Sp\Resources\SubResellers\Pages\EditSubReseller;
use App\Filament\Sp\Resources\SubResellers\Pages\ListSubResellers;
use App\Filament\Sp\Resources\SubResellers\Pages\ViewSubReseller;
use App\Models\User;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use LaraZeus\Tabler\Tabler;
use UnitEnum;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;

final class SubResellerResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $slug = 'sub-resellers';

    protected static string|UnitEnum|null $navigationGroup = 'Users & Resellers';

    protected static ?string $navigationLabel = 'Sub-Resellers (SSP)';

    protected static string|BackedEnum|null $navigationIcon = Tabler::GitBranch;

    protected static ?string $modelLabel = 'Sub-Reseller (SSP)';

    protected static ?string $pluralModelLabel = 'Sub-Resellers (SSP)';

    protected static ?int $navigationSort = 3;

    public static function getNavigationBadge(): ?string
    {
        $count = self::getEloquentQuery()->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'primary';
    }

    public static function canViewAny(): bool
    {
        return auth()->check() && (auth()->user()->isDirectSp() || auth()->user()->isAdmin());
    }

    public static function form(Schema $schema): Schema
    {
        $spPulseRate = (float) (auth()->user()->pulse_rate ?? 0.10);

        return $schema
            ->components([
                Section::make()
                    ->heading('Sub-Reseller (SP) Information')
                    ->description('Create or manage a Sub-Reseller under your agency. They will get their own /sp Reseller Portal, custom branding, and customer signup links.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Reseller Full Name')
                            ->prefixIcon(Tabler::User)
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, callable $set, callable $get): void {
                                if (blank($get('username')) && filled($state)) {
                                    $set('username', User::generateUniqueUsername($state));
                                }
                            }),
                        TextInput::make('username')
                            ->label('User Name (Identity)')
                            ->prefix('@')
                            ->placeholder('e.g. agency-partner')
                            ->required()
                            ->maxLength(100)
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->helperText('Unique User Name identity used for login and their reseller signup/login links.'),
                        TextInput::make('company_name')
                            ->label('Company / Agency Name')
                            ->prefixIcon(Tabler::Building)
                            ->maxLength(255),
                        TextInput::make('brand_name')
                            ->label('White-label Brand Name')
                            ->prefixIcon(Tabler::BuildingStore)
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Email Address')
                            ->prefixIcon(Tabler::Mail)
                            ->required()
                            ->email()
                            ->unique(table: 'users', column: 'email', ignoreRecord: true, modifyRuleUsing: fn ($rule) => $rule->whereNull('deleted_at'))
                            ->maxLength(255),
                        PhoneInput::make('phone')
                            ->label('Phone Number')
                            ->required()
                            ->defaultCountry('BD')
                            ->rules('phone'),
                        TextInput::make('password')
                            ->label('Password')
                            ->hint('Leave empty to keep existing password.')
                            ->password()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->revealable()
                            ->maxLength(255)
                            ->dehydrated(fn ($state) => filled($state))
                            ->prefixAction(Action::make('generate_password')
                                ->label('Generate')
                                ->iconButton()
                                ->icon(Heroicon::ArrowPath)
                                ->action(function (TextInput $component) {
                                    $component->state(bin2hex(random_bytes(4)));
                                })
                            ),
                        Select::make('status')
                            ->label('Account Status')
                            ->prefixIcon(Tabler::UserCheck)
                            ->options(UserStatus::class)
                            ->default(UserStatus::Approved)
                            ->required()
                            ->native(false),
                    ]),
                Tabs::make('Tabs')
                    ->tabs([
                        Tab::make('Wholesale Rate & Caller IDs')
                            ->schema([
                                TextInput::make('pulse_rate')
                                    ->label('Sub-Reseller Wholesale Pulse Rate')
                                    ->prefix('BDT')
                                    ->numeric()
                                    ->minValue($spPulseRate)
                                    ->default($spPulseRate + 0.02)
                                    ->required()
                                    ->helperText('Your base cost is BDT '.$spPulseRate.'/pulse. Set the wholesale rate for this Sub-Reseller.'),
                                TextInput::make('pulse_duration')
                                    ->prefixIcon(Tabler::ClockRecord)
                                    ->label('Pulse Duration')
                                    ->suffix('seconds')
                                    ->numeric()
                                    ->minValue(1)
                                    ->step(1)
                                    ->default(auth()->user()->pulse_duration ?? 10)
                                    ->required(),
                                Select::make('audio_type')
                                    ->prefixIcon(Tabler::MusicBolt)
                                    ->label('Audio Type Allowed')
                                    ->options(UserAudioType::class)
                                    ->default('both')
                                    ->required()
                                    ->native(false),
                                Select::make('callers')
                                    ->relationship('callers', 'caller_number', modifyQueryUsing: function ($query) {
                                        $spCallerIds = auth()->user()->callers()->pluck('callers.id');

                                        return $query->whereIn('callers.id', $spCallerIds)->where('callers.enabled', true);
                                    })
                                    ->getOptionLabelFromRecordUsing(fn (\App\Models\Caller $record): string => "{$record->caller_name} <{$record->caller_number}>")
                                    ->label('Allocated Caller IDs')
                                    ->multiple()
                                    ->preload()
                                    ->searchable()
                                    ->hintAction(
                                        Action::make('select_all_callers')
                                            ->label('Select All My Caller IDs')
                                            ->icon(Tabler::Checks)
                                            ->action(function (Select $component): void {
                                                $allIds = auth()->user()->callers()->where('callers.enabled', true)->pluck('callers.id')->toArray();
                                                $component->state($allIds);
                                            })
                                    )
                                    ->helperText('Select which of your allocated Caller IDs this Sub-Reseller and their customers can use.'),
                            ]),
                        Tab::make('Permissions & Domain')
                            ->schema([
                                TextInput::make('custom_domain')
                                    ->label('Sub-Reseller Custom Domain (Optional)')
                                    ->prefixIcon(Tabler::WorldWww)
                                    ->placeholder('e.g. voice.partnerbrand.com')
                                    ->unique(ignoreRecord: true),
                                Toggle::make('auto_approve_audio')
                                    ->label('Auto Approve Audio')
                                    ->default(true),
                                Toggle::make('auto_approve_campaigns')
                                    ->label('Auto Approve Campaigns')
                                    ->default(true),
                            ]),
                    ])
                    ->persistTab()
                    ->id('sub_reseller_sp_tabs'),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Sub-Reseller Details')
                    ->icon(Tabler::BuildingStore)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('id')->label('User ID')->prefix('#')->badge()->color('gray')->copyable(),
                        TextEntry::make('username')->label('User Name (Identity)')->prefix('@')->badge()->color('primary')->copyable(),
                        TextEntry::make('type')->label('Role')->badge(),
                        TextEntry::make('name')->label('Full Name'),
                        TextEntry::make('company_name')->label('Company / Agency')->placeholder('N/A'),
                        TextEntry::make('brand_name')->label('Brand Name')->placeholder('N/A'),
                        TextEntry::make('email')->label('Email')->copyable(),
                        TextEntry::make('phone')->label('Phone')->copyable(),
                        TextEntry::make('balance')->label('Wallet Balance')->money('BDT')->badge()->color('success'),
                        TextEntry::make('customers_count')
                            ->label('Total Customers')
                            ->state(fn (User $record) => $record->customers()->count())
                            ->badge()
                            ->color('info'),
                        TextEntry::make('pulse_rate')->label('Wholesale Pulse Rate')->money('BDT'),
                        TextEntry::make('pulse_duration')->label('Pulse Duration')->suffix(' seconds'),
                        TextEntry::make('status')->label('Status')->badge(),
                        TextEntry::make('signup_link')
                            ->label('Sub-Reseller Signup Link')
                            ->state(fn (User $record) => url(($record->username ?: 'reseller').'/'.$record->id.'/register'))
                            ->copyable(),
                        TextEntry::make('login_link')
                            ->label('Sub-Reseller Login Link')
                            ->state(fn (User $record) => url(($record->username ?: 'reseller').'/'.$record->id.'/login'))
                            ->copyable(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', direction: 'desc')
            ->columns([
                TextColumn::make('id')
                    ->label('User ID')
                    ->prefix('#')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->copyable()
                    ->sortable(),
                TextColumn::make('username')
                    ->label('User Name (Identity)')
                    ->prefix('@')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->copyable()
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Reseller Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('brand_name')
                    ->label('Brand / Company')
                    ->formatStateUsing(fn (User $record) => $record->brand_name ?: $record->company_name ?: '-')
                    ->searchable(['brand_name', 'company_name']),
                TextColumn::make('phone')
                    ->label('Phone')
                    ->searchable(),
                TextColumn::make('customers_count')
                    ->label('Sub-Clients')
                    ->counts('customers')
                    ->badge()
                    ->color('info')
                    ->alignCenter()
                    ->sortable(),
                TextColumn::make('callers_count')
                    ->label('Caller IDs')
                    ->counts('callers')
                    ->badge()
                    ->color('primary')
                    ->alignCenter()
                    ->sortable(),
                TextColumn::make('balance')
                    ->label('Wallet Balance')
                    ->money('BDT')
                    ->badge()
                    ->color('success')
                    ->alignCenter()
                    ->sortable(),
                TextColumn::make('pulse_rate')
                    ->label('Wholesale Rate')
                    ->formatStateUsing(fn (User $record) => 'BDT '.number_format((float) $record->pulse_rate, 4)." / {$record->pulse_duration}s")
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                ApprovalAction::getQuickApproveAction(),
                ApprovalAction::make(),
                ImpersonateAction::make('/sp/sub-resellers')->button()->size('sm'),
                TransferBalanceAction::make()->label('Recharge Reseller'),
                ActionGroup::make([
                    ImpersonateAction::make('/sp/sub-resellers', 'impersonate_menu'),
                    ViewAction::make()->label('View Details'),
                    EditAction::make()->label('Edit Sub-Reseller'),
                    DeleteAction::make(),
                ]),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSubResellers::route('/'),
            'create' => CreateSubReseller::route('/create'),
            'view' => ViewSubReseller::route('/{record}'),
            'edit' => EditSubReseller::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('parent_id', auth()->id())
            ->whereIn('type', [UserType::Ssp, UserType::Sp]);
    }
}
