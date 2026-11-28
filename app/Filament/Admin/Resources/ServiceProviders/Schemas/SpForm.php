<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\ServiceProviders\Schemas;

use App\Enums\UserAudioType;
use App\Models\Caller;
use App\Settings\CallingSetting;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use LaraZeus\Tabler\Tabler;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;

final class SpForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('SP Information')
                    ->description('Basic information about the SP.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Full Name')
                            ->prefixIcon(Tabler::User)
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, callable $set, callable $get): void {
                                if (blank($get('username')) && filled($state)) {
                                    $set('username', \App\Models\User::generateUniqueUsername($state));
                                }
                            }),
                        TextInput::make('username')
                            ->label('User Name (Identity)')
                            ->prefix('@')
                            ->placeholder('e.g. agency-telecom')
                            ->required()
                            ->maxLength(100)
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->helperText('Unique User Name identity used for login and reseller signup/login links.'),
                        Select::make('type')
                            ->label('Reseller Role (SP / SSP)')
                            ->prefixIcon(Tabler::ShieldCheck)
                            ->options([
                                \App\Enums\UserType::Sp->value => 'Reseller (SP - Main Service Provider)',
                                \App\Enums\UserType::Ssp->value => 'Sub-Reseller (SSP - Under a Reseller)',
                            ])
                            ->default(\App\Enums\UserType::Sp->value)
                            ->required()
                            ->live()
                            ->native(false),
                        Select::make('parent_id')
                            ->label('Parent Reseller (For SSP)')
                            ->prefixIcon(Tabler::BuildingStore)
                            ->options(fn () => \App\Models\User::whereIn('type', [\App\Enums\UserType::Sp, \App\Enums\UserType::Ssp])
                                ->get()
                                ->mapWithKeys(fn (\App\Models\User $u) => [
                                    $u->id => "{$u->name} (@{$u->username} • #{$u->id})",
                                ])
                                ->toArray())
                            ->searchable()
                            ->preload()
                            ->placeholder('Direct under Super Admin'),
                        TextInput::make('company_name')
                            ->label('Company / Agency Name')
                            ->prefixIcon(Tabler::Building)
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Email Address')
                            ->prefixIcon(Tabler::Mail)
                            ->required()
                            ->email()
                            ->maxLength(255)
                            ->unique(table: 'users', column: 'email', ignoreRecord: true, modifyRuleUsing: fn ($rule) => $rule->whereNull('deleted_at')),
                        PhoneInput::make('phone')
                            ->label('Phone Number')
                            ->required()
                            ->defaultCountry('BD')
                            ->rules('phone'),
                        TextInput::make('password')
                            ->label('Password')
                            ->hint('Leave empty to keep current password.')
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
                    ]),
                Tabs::make('Tabs')
                    ->tabs([
                        Tab::make('Calling & Wholesale Rates')
                            ->schema([
                                Select::make('tariff_plan_id')
                                    ->prefixIcon(Tabler::ReceiptTax)
                                    ->label('Assign Tariff Plan')
                                    ->relationship('tariffPlan', 'name', modifyQueryUsing: fn ($query) => $query->where('enabled', true))
                                    ->getOptionLabelFromRecordUsing(fn ($record): string => "{$record->name} (৳{$record->selling_rate} / {$record->pulse_duration}s)")
                                    ->preload()
                                    ->searchable()
                                    ->live()
                                    ->afterStateUpdated(function ($state, callable $set) {
                                        if ($state) {
                                            $plan = \App\Models\TariffPlan::find($state);
                                            if ($plan) {
                                                $set('pulse_rate', $plan->selling_rate);
                                                $set('pulse_duration', $plan->pulse_duration);
                                            }
                                        }
                                    })
                                    ->helperText('Select a Tariff Plan to auto-fill wholesale pulse rate and duration for this Reseller.'),
                                Select::make('callers')
                                    ->prefixIcon(Tabler::IdBadge)
                                    ->label('Assigned Caller IDs / Trunks')
                                    ->relationship('callers')
                                    ->searchable(['caller_name', 'caller_number'])
                                    ->getOptionLabelFromRecordUsing(fn (Caller $record): string => $record->name)
                                    ->multiple()
                                    ->preload(),
                                Select::make('audio_type')
                                    ->prefixIcon(Tabler::MusicBolt)
                                    ->label('Audio Type Allowed')
                                    ->options(UserAudioType::class)
                                    ->default('both')
                                    ->required()
                                    ->native(false)
                                    ->selectablePlaceholder(false),
                                TextInput::make('pulse_rate')
                                    ->label('SP Wholesale Pulse Rate')
                                    ->prefix('BDT')
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(app(CallingSetting::class)->pulse_rate)
                                    ->required()
                                    ->helperText('Wholesale cost per pulse charged to this SP.'),
                                TextInput::make('pulse_duration')
                                    ->prefixIcon(Tabler::ClockRecord)
                                    ->label('Pulse Duration')
                                    ->suffix('seconds')
                                    ->numeric()
                                    ->minValue(1)
                                    ->step(1)
                                    ->default(app(CallingSetting::class)->pulse_duration)
                                    ->required(),
                            ]),
                        Tab::make('Approvals')
                            ->schema([
                                Toggle::make('auto_approve_audio')
                                    ->label('Auto Approve Audio for this SP')
                                    ->default(true)
                                    ->required(),
                                Toggle::make('auto_approve_campaigns')
                                    ->label('Auto Approve Campaigns for this SP')
                                    ->default(true)
                                    ->required(),
                            ]),
                        Tab::make('PipraPay Merchant Gateway')
                            ->icon(Tabler::BuildingBank)
                            ->schema([
                                Toggle::make('is_piprapay_active')
                                    ->label('Allow Direct Customer Payment Collection')
                                    ->helperText('When enabled, balance deposits from this SP\'s customers will deposit directly into this SP\'s PipraPay merchant account.'),
                                TextInput::make('piprapay_api_key')
                                    ->label('SP PipraPay Merchant API Key')
                                    ->password()
                                    ->revealable()
                                    ->helperText('The MHS-PIPRAPAY-API-KEY from the SP\'s PipraPay merchant account.'),
                                TextInput::make('piprapay_base_url')
                                    ->label('API Base URL')
                                    ->default('https://epay.softcents.com/api')
                                    ->helperText('Default: https://epay.softcents.com/api'),
                            ]),
                        Tab::make('White-label & Custom Domain')
                            ->icon(Tabler::WorldWww)
                            ->schema([
                                TextInput::make('custom_domain')
                                    ->label('Reseller Custom Domain')
                                    ->prefixIcon(Tabler::WorldWww)
                                    ->placeholder('e.g. voice.mybrand.com')
                                    ->unique(ignoreRecord: true)
                                    ->helperText('Mapped domain for this reseller. Points to 138.252.124.48 or CNAME vsms.softcents.com.'),
                                TextInput::make('brand_name')
                                    ->label('Brand / Agency Display Name')
                                    ->prefixIcon(Tabler::BuildingStore),
                                TextInput::make('support_phone')
                                    ->label('Support Helpline / WhatsApp')
                                    ->prefixIcon(Tabler::Phone),
                                TextInput::make('support_email')
                                    ->label('Support Email')
                                    ->prefixIcon(Tabler::Mail)
                                    ->email(),
                            ]),
                    ])
                    ->persistTab()
                    ->id('sp_form_tabs'),
            ]);
    }
}
