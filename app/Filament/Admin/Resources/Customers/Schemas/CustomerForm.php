<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Customers\Schemas;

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

final class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->heading('Customer Information')
                    ->description('Basic information about the customer.')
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
                            ->label('User Name (Master SSO ID)')
                            ->prefix('@')
                            ->placeholder('e.g. customer-name')
                            ->required()
                            ->maxLength(100)
                            ->alphaDash()
                            ->unique(table: 'users', column: 'username', ignoreRecord: true, modifyRuleUsing: fn ($rule) => $rule->whereNull('deleted_at'))
                            ->disabled(fn (string $context): bool => $context === 'edit')
                            ->dehydrated(fn (string $context): bool => $context !== 'edit')
                            ->helperText(fn (string $context): string => $context === 'edit'
                                ? '🔒 Username cannot be changed.'
                                : 'Mandatory unique username.'),
                        TextInput::make('company_name')
                            ->label('Company / Organization')
                            ->placeholder('e.g. My Company Ltd')
                            ->prefixIcon(Tabler::Building)
                            ->maxLength(255),
                        TextInput::make('email')
                            ->label('Email')
                            ->prefixIcon(Tabler::Mail)
                            ->required()
                            ->email()
                            ->maxLength(255)
                            ->unique(table: 'users', column: 'email', ignoreRecord: true, modifyRuleUsing: fn ($rule) => $rule->whereNull('deleted_at')),
                        PhoneInput::make('phone')
                            ->label('Phone')
                            ->required()
                            ->defaultCountry('BD')
                            ->rules('phone'),
                        TextInput::make('password')
                            ->label('Password')
                            ->hint('Leave empty to keep the current password.')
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
                        Tab::make('Calling')
                            ->schema([
                                Select::make('tariff_plan_id')
                                    ->prefixIcon(Tabler::ReceiptTax)
                                    ->label('Assigned Tariff Plan')
                                    ->relationship('tariffPlan', 'name')
                                    ->preload()
                                    ->searchable()
                                    ->helperText('Assigning a Tariff Plan sets the client pulse rate automatically.'),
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
                                    ->helperText('Select a Tariff Plan to auto-fill pulse rate and duration for this customer.'),
                                Select::make('callers')
                                    ->prefixIcon(Tabler::IdBadge)
                                    ->label('Callers')
                                    ->relationship('callers')
                                    ->searchable(['caller_name', 'caller_number'])
                                    ->getOptionLabelFromRecordUsing(fn (Caller $record): string => $record->name)
                                    ->multiple()
                                    ->preload(),
                                Select::make('audio_type')
                                    ->prefixIcon(Tabler::MusicBolt)
                                    ->label('Audio Type')
                                    ->options(UserAudioType::class)
                                    ->default('both')
                                    ->required()
                                    ->native(false)
                                    ->selectablePlaceholder(false),
                                TextInput::make('pulse_rate')
                                    ->label('Pulse Rate')
                                    ->prefix('BDT')
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(app(CallingSetting::class)->pulse_rate)
                                    ->required(),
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
                        Tab::make('KYC & Documents')
                            ->icon(Tabler::IdBadge)
                            ->schema([
                                TextInput::make('nid_number')
                                    ->label('NID Number')
                                    ->prefixIcon(Tabler::Id),
                                TextInput::make('company_name')
                                    ->label('Company / Business Name')
                                    ->placeholder('e.g. My Company Ltd'),
                                \Filament\Forms\Components\FileUpload::make('front_nid')
                                    ->label('NID Front Part')
                                    ->disk('public')
                                    ->directory('ids')
                                    ->visibility('public')
                                    ->image()
                                    ->openable()
                                    ->downloadable(),
                                \Filament\Forms\Components\FileUpload::make('back_nid')
                                    ->label('NID Back Part')
                                    ->disk('public')
                                    ->directory('ids')
                                    ->visibility('public')
                                    ->image()
                                    ->openable()
                                    ->downloadable(),
                                \Filament\Forms\Components\FileUpload::make('user_photo')
                                    ->label('Applicant / Live Photo')
                                    ->disk('public')
                                    ->directory('ids')
                                    ->visibility('public')
                                    ->image()
                                    ->openable()
                                    ->downloadable(),
                                \Filament\Forms\Components\FileUpload::make('trade_license')
                                    ->label('Trade License Document (Image or PDF)')
                                    ->disk('public')
                                    ->directory('ids')
                                    ->visibility('public')
                                    ->acceptedFileTypes(['image/*', 'application/pdf'])
                                    ->openable()
                                    ->downloadable(),
                            ]),
                        Tab::make('Approval')
                            ->schema([
                                Toggle::make('auto_approve_audio')
                                    ->label('Auto Approve Audio')
                                    ->default(true)
                                    ->required(),
                                Toggle::make('auto_approve_campaigns')
                                    ->label('Auto Approve Campaigns')
                                    ->default(false)
                                    ->required(),
                            ]),
                        Tab::make('Affiliate & Referral')
                            ->icon(Tabler::Gift)
                            ->schema([
                                TextInput::make('referral_code')
                                    ->label('User Unique Referral Code')
                                    ->disabled(),
                                Select::make('referred_by')
                                    ->label('Referred By (Affiliate Partner)')
                                    ->relationship('referrer', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->nullable(),
                                TextInput::make('affiliate_balance')
                                    ->label('Affiliate Earnings Balance')
                                    ->prefix('BDT')
                                    ->numeric()
                                    ->disabled(),
                                TextInput::make('affiliate_commission_rate')
                                    ->label('Custom Commission Rate %')
                                    ->suffix('%')
                                    ->numeric()
                                    ->helperText('Leave empty to use global default (5.00%).'),
                                Toggle::make('is_affiliate_active')
                                    ->label('Can Earn Affiliate Commissions')
                                    ->default(true),
                            ]),
                        Tab::make('API & Security')
                            ->icon(Tabler::ShieldCheck)
                            ->schema([
                                Toggle::make('is_ip_whitelist_enabled')
                                    ->label('Enable API IP Whitelist')
                                    ->helperText('When enabled, only incoming API requests from allowed IP addresses will be accepted.'),
                                \Filament\Forms\Components\Textarea::make('api_ip_whitelist')
                                    ->label('Whitelisted Server IP Addresses')
                                    ->placeholder("103.145.23.1\n103.145.23.2\n192.168.1.0/24")
                                    ->rows(4)
                                    ->helperText('Enter allowed IPv4 or CIDR blocks (one per line or comma-separated). Leave empty or disable to allow all IPs.'),
                            ]),
                    ])
                    ->persistTab()
                    ->id('customer_form_tabs'),
            ]);
    }
}
