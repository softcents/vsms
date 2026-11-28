<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Customers\Schemas;

use App\Enums\UserAudioType;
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
        $spPulseRate = auth()->user()->pulse_rate ?? 0.10;

        return $schema
            ->components([
                Section::make()
                    ->heading('Customer Information')
                    ->description('Details of client account managed under your SP.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Customer Full Name')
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
                            ->placeholder('e.g. client-name')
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
                        Select::make('type')
                            ->label('Account Role (Customer / Sub-Reseller SSP)')
                            ->prefixIcon(Tabler::ShieldCheck)
                            ->options([
                                \App\Enums\UserType::User->value => 'Customer (Regular Client)',
                                \App\Enums\UserType::Ssp->value => 'Sub-Reseller (SSP)',
                            ])
                            ->default(\App\Enums\UserType::User->value)
                            ->required()
                            ->native(false)
                            ->helperText('Select "Sub-Reseller (SSP)" to allow this user to access the /sp Reseller Portal, add their own customers/sub-resellers, and use white-label branding.'),
                        Select::make('status')
                            ->label('Account Approval Status')
                            ->prefixIcon(Tabler::UserCheck)
                            ->options(\App\Enums\UserStatus::class)
                            ->default(\App\Enums\UserStatus::Approved)
                            ->required()
                            ->native(false),
                    ]),
                Tabs::make('Tabs')
                    ->tabs([
                        Tab::make('Calling & Rate')
                            ->schema([
                                Select::make('tariff_plan_id')
                                    ->prefixIcon(Tabler::ReceiptTax)
                                    ->label('Assign Tariff Plan')
                                    ->relationship('tariffPlan', 'name', modifyQueryUsing: function ($query) {
                                        $spId = auth()->id();

                                        return $query->where('enabled', true)
                                            ->where(fn ($q) => $q->whereNull('user_id')->orWhere('user_id', $spId));
                                    })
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
                                    ->helperText('Select a Tariff Plan to auto-fill retail pulse rate and duration for this customer.'),
                                Select::make('audio_type')
                                    ->prefixIcon(Tabler::MusicBolt)
                                    ->label('Audio Type Allowed')
                                    ->options(UserAudioType::class)
                                    ->default('both')
                                    ->required()
                                    ->native(false),
                                TextInput::make('pulse_rate')
                                    ->label('Retail Pulse Rate (Charged to Customer)')
                                    ->prefix('BDT')
                                    ->numeric()
                                    ->minValue((float) $spPulseRate)
                                    ->default((float) $spPulseRate + 0.02)
                                    ->required()
                                    ->helperText('Your base wholesale cost is BDT '.$spPulseRate.'/pulse. Set customer retail price above this.'),
                                TextInput::make('pulse_duration')
                                    ->prefixIcon(Tabler::ClockRecord)
                                    ->label('Pulse Duration')
                                    ->suffix('seconds')
                                    ->numeric()
                                    ->minValue(1)
                                    ->step(1)
                                    ->default(auth()->user()->pulse_duration ?? 10)
                                    ->required(),
                            ]),
                        Tab::make('Caller IDs')
                            ->schema([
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
                                    ->helperText('Select which Caller IDs this customer is authorized to broadcast from.'),
                            ]),
                        Tab::make('Permissions')
                            ->schema([
                                Toggle::make('auto_approve_audio')
                                    ->label('Auto Approve Audio')
                                    ->default(true),
                                Toggle::make('auto_approve_campaigns')
                                    ->label('Auto Approve Campaigns')
                                    ->default(true),
                            ]),
                        Tab::make('KYC Documents')
                            ->schema([
                                \Filament\Forms\Components\FileUpload::make('user_photo')
                                    ->label('Applicant Photo (Profile Pic)')
                                    ->image()
                                    ->directory('ids')
                                    ->visibility('private')
                                    ->maxSize(2048),
                                \Filament\Forms\Components\FileUpload::make('trade_license')
                                    ->label('Trade License (Optional / Business)')
                                    ->acceptedFileTypes(['image/*', 'application/pdf'])
                                    ->directory('ids')
                                    ->visibility('private')
                                    ->maxSize(5120),
                                \Filament\Forms\Components\FileUpload::make('front_nid')
                                    ->label('Front Side of NID')
                                    ->image()
                                    ->directory('ids')
                                    ->visibility('private')
                                    ->maxSize(2048),
                                \Filament\Forms\Components\FileUpload::make('back_nid')
                                    ->label('Back Side of NID')
                                    ->image()
                                    ->directory('ids')
                                    ->visibility('private')
                                    ->maxSize(2048),
                            ])
                            ->columns(2),
                    ])
                    ->persistTab()
                    ->id('customer_sp_tabs'),
            ]);
    }
}
