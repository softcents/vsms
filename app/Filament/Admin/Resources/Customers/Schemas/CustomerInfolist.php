<?php

declare(strict_types=1);

namespace App\Filament\Admin\Resources\Customers\Schemas;

use App\Models\User;
use BackedEnum;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;
use LaraZeus\Tabler\Tabler;

final class CustomerInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                // Row 1: Proportional Side-by-Side Cards (Customer Overview & Contact Information)
                Grid::make(['default' => 1, 'lg' => 2])
                    ->schema([
                        Section::make('Customer Overview')
                            ->description('Essential account identity and credentials')
                            ->icon(Tabler::UserCircle)
                            ->schema([
                                TextEntry::make('id')
                                    ->label('Customer ID')
                                    ->prefix('#')
                                    ->badge()
                                    ->color('gray')
                                    ->copyable()
                                    ->icon(Tabler::Id),
                                TextEntry::make('username')
                                    ->label('Username')
                                    ->prefix('@')
                                    ->badge()
                                    ->color('primary')
                                    ->copyable()
                                    ->icon(Tabler::At),
                                TextEntry::make('name')
                                    ->label('Full Name')
                                    ->weight('bold')
                                    ->icon(Tabler::User),
                                TextEntry::make('company_name')
                                    ->label('Company / Business')
                                    ->placeholder('Personal / Individual')
                                    ->icon(Tabler::Building),
                                TextEntry::make('type')
                                    ->label('Account Role')
                                    ->icon(Tabler::ShieldCheck)
                                    ->badge(),
                                TextEntry::make('verification_status')
                                    ->label('Email Verification')
                                    ->icon(Tabler::RosetteDiscountCheck)
                                    ->badge()
                                    ->state(fn (User $record): string => $record->email_verified_at ? 'Verified' : 'Unverified')
                                    ->color(fn (string $state): string => $state === 'Verified' ? 'success' : 'warning'),
                                TextEntry::make('status')
                                    ->label('Approval Status')
                                    ->badge()
                                    ->color(fn ($state): string => match ($state instanceof BackedEnum ? $state->value : (string) $state) {
                                        'approved' => 'success',
                                        'pending' => 'warning',
                                        'rejected', 'banned' => 'danger',
                                        default => 'gray',
                                    }),
                                TextEntry::make('tariffPlan.name')
                                    ->label('Tariff Plan')
                                    ->icon(Tabler::Receipt)
                                    ->badge()
                                    ->color('info')
                                    ->default('Standard Plan'),
                            ])
                            ->columns(['default' => 1, 'sm' => 2])
                            ->collapsible(),

                        Section::make('Contact Information')
                            ->description('Direct communication and portal channels')
                            ->icon(Tabler::Messages)
                            ->schema([
                                TextEntry::make('email')
                                    ->label('Email Address')
                                    ->icon(Tabler::Mail)
                                    ->copyable()
                                    ->copyMessage('Email address copied!')
                                    ->copyMessageDuration(1500),
                                TextEntry::make('phone')
                                    ->label('Phone Number')
                                    ->icon(Tabler::Phone)
                                    ->copyable()
                                    ->copyMessage('Phone number copied!')
                                    ->copyMessageDuration(1500)
                                    ->placeholder('No phone provided'),
                                TextEntry::make('referral_code')
                                    ->label('Referral Code')
                                    ->icon(Tabler::Gift)
                                    ->badge()
                                    ->color('gray')
                                    ->copyable()
                                    ->placeholder('None'),
                                TextEntry::make('custom_domain')
                                    ->label('Custom Domain')
                                    ->icon(Tabler::World)
                                    ->placeholder('Default Softcents Portal')
                                    ->copyable(),
                                TextEntry::make('created_at')
                                    ->label('Member Since')
                                    ->icon(Tabler::Calendar)
                                    ->dateTime('M j, Y h:i A'),
                                TextEntry::make('updated_at')
                                    ->label('Last Updated')
                                    ->icon(Tabler::Clock)
                                    ->since(),
                            ])
                            ->columns(['default' => 1, 'sm' => 2])
                            ->collapsible(),
                    ]),

                // Row 2: Responsive Grid Layout (Account & Billing and Activity & Statistics)
                Grid::make(['default' => 1, 'lg' => 2])
                    ->schema([
                        Section::make('Account & Billing')
                            ->description('Wallet balance and call pulse configurations')
                            ->icon(Tabler::Coin)
                            ->schema([
                                TextEntry::make('balance')
                                    ->label('Current Balance')
                                    ->icon(Tabler::Wallet)
                                    ->money('BDT')
                                    ->size('lg')
                                    ->weight('bold')
                                    ->color(fn ($state) => $state > 0 ? 'success' : ($state < 0 ? 'danger' : 'gray')),
                                TextEntry::make('pulse_rate')
                                    ->label('Pulse Rate')
                                    ->icon(Tabler::Activity)
                                    ->numeric(decimalPlaces: 2)
                                    ->suffix(' BDT /min')
                                    ->placeholder('Not configured'),
                                TextEntry::make('pulse_duration')
                                    ->label('Pulse Duration')
                                    ->icon(Tabler::Clock)
                                    ->numeric()
                                    ->suffix(' seconds')
                                    ->placeholder('Not configured'),
                                TextEntry::make('audio_type')
                                    ->label('Audio Mode')
                                    ->icon(Tabler::Volume)
                                    ->badge()
                                    ->color('primary')
                                    ->placeholder('Not specified'),
                                TextEntry::make('low_balance_threshold')
                                    ->label('Low Balance Threshold')
                                    ->icon(Tabler::Bell)
                                    ->money('BDT')
                                    ->placeholder('৳50.00'),
                                TextEntry::make('affiliate_balance')
                                    ->label('Affiliate Earnings')
                                    ->icon(Tabler::Coins)
                                    ->money('BDT')
                                    ->placeholder('৳0.00'),
                            ])
                            ->columns(['default' => 1, 'sm' => 2])
                            ->collapsible(),

                        Section::make('Activity & Statistics')
                            ->description('Aggregated usage and engagement summary')
                            ->icon(Tabler::ChartBar)
                            ->schema([
                                TextEntry::make('campaigns_count')
                                    ->label('Total Campaigns')
                                    ->icon(Tabler::Speakerphone)
                                    ->counts('campaigns')
                                    ->numeric()
                                    ->default(0)
                                    ->badge()
                                    ->color('info'),
                                TextEntry::make('calls_count')
                                    ->label('Total Calls')
                                    ->icon(Tabler::PhoneOutgoing)
                                    ->counts('calls')
                                    ->numeric()
                                    ->default(0)
                                    ->badge()
                                    ->color('success'),
                                TextEntry::make('audio_count')
                                    ->label('Audio Recordings')
                                    ->icon(Tabler::Music)
                                    ->counts('audio')
                                    ->numeric()
                                    ->default(0)
                                    ->badge()
                                    ->color('purple'),
                                TextEntry::make('groups_count')
                                    ->label('Contact Groups')
                                    ->icon(Tabler::AddressBook)
                                    ->counts('groups')
                                    ->numeric()
                                    ->default(0)
                                    ->badge()
                                    ->color('warning'),
                                TextEntry::make('templates_count')
                                    ->label('SMS Templates')
                                    ->icon(Tabler::Files)
                                    ->counts('templates')
                                    ->numeric()
                                    ->default(0)
                                    ->badge()
                                    ->color('indigo'),
                                TextEntry::make('deposits_count')
                                    ->label('Total Deposits')
                                    ->icon(Tabler::Cash)
                                    ->counts('deposits')
                                    ->numeric()
                                    ->default(0)
                                    ->badge()
                                    ->color('cyan'),
                            ])
                            ->columns(['default' => 2, 'sm' => 3])
                            ->collapsible(),
                    ]),

                // Row 3: KYC & Verification Documents (Full Width with Document Cards)
                Section::make('KYC & Verification Documents')
                    ->description('National ID, Live Face Photo, and Trade License')
                    ->icon(Tabler::IdBadge)
                    ->schema([
                        Grid::make(['default' => 1, 'sm' => 2])
                            ->schema([
                                TextEntry::make('nid_number')
                                    ->label('National ID (NID) Number')
                                    ->badge()
                                    ->color('primary')
                                    ->icon(Tabler::Id)
                                    ->placeholder('Not Provided'),
                                TextEntry::make('company_name')
                                    ->label('Verified Business Name')
                                    ->badge()
                                    ->color('gray')
                                    ->icon(Tabler::Building)
                                    ->placeholder('Individual Account'),
                            ]),

                        Grid::make(['default' => 1, 'sm' => 2, 'lg' => 4])
                            ->schema([
                                TextEntry::make('user_photo')
                                    ->label('Applicant / Live Photo')
                                    ->formatStateUsing(function ($state, User $record): HtmlString {
                                        $url = $record->user_photo_url;
                                        if (! $url || empty($state)) {
                                            return new HtmlString('<div class="p-6 bg-gray-50 dark:bg-gray-800/60 border border-dashed border-gray-300 dark:border-gray-700 rounded-xl text-center text-xs text-gray-400 font-medium">No Live Photo Uploaded</div>');
                                        }

                                        return new HtmlString("
                                            <div class='flex flex-col gap-2'>
                                                <a href='{$url}' target='_blank' class='block group relative rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 hover:border-primary-500 transition shadow-sm bg-black/5'>
                                                    <img src='{$url}' alt='Applicant Photo' class='w-full h-44 object-contain rounded-xl transition duration-300 group-hover:scale-105' />
                                                    <span class='absolute bottom-2 right-2 bg-black/75 hover:bg-black text-white text-xs px-2.5 py-1 rounded-md shadow flex items-center gap-1 font-medium'>
                                                        🔍 View Full
                                                    </span>
                                                </a>
                                            </div>
                                        ");
                                    }),

                                TextEntry::make('front_nid')
                                    ->label('Front Side of NID')
                                    ->formatStateUsing(function ($state, User $record): HtmlString {
                                        $url = $record->front_nid_url;
                                        if (! $url || empty($state)) {
                                            return new HtmlString('<div class="p-6 bg-gray-50 dark:bg-gray-800/60 border border-dashed border-gray-300 dark:border-gray-700 rounded-xl text-center text-xs text-gray-400 font-medium">No Front NID Uploaded</div>');
                                        }

                                        return new HtmlString("
                                            <div class='flex flex-col gap-2'>
                                                <a href='{$url}' target='_blank' class='block group relative rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 hover:border-primary-500 transition shadow-sm bg-black/5'>
                                                    <img src='{$url}' alt='Front NID' class='w-full h-44 object-contain rounded-xl transition duration-300 group-hover:scale-105' />
                                                    <span class='absolute bottom-2 right-2 bg-black/75 hover:bg-black text-white text-xs px-2.5 py-1 rounded-md shadow flex items-center gap-1 font-medium'>
                                                        🔍 View Full
                                                    </span>
                                                </a>
                                            </div>
                                        ");
                                    }),

                                TextEntry::make('back_nid')
                                    ->label('Back Side of NID')
                                    ->formatStateUsing(function ($state, User $record): HtmlString {
                                        $url = $record->back_nid_url;
                                        if (! $url || empty($state)) {
                                            return new HtmlString('<div class="p-6 bg-gray-50 dark:bg-gray-800/60 border border-dashed border-gray-300 dark:border-gray-700 rounded-xl text-center text-xs text-gray-400 font-medium">No Back NID Uploaded</div>');
                                        }

                                        return new HtmlString("
                                            <div class='flex flex-col gap-2'>
                                                <a href='{$url}' target='_blank' class='block group relative rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 hover:border-primary-500 transition shadow-sm bg-black/5'>
                                                    <img src='{$url}' alt='Back NID' class='w-full h-44 object-contain rounded-xl transition duration-300 group-hover:scale-105' />
                                                    <span class='absolute bottom-2 right-2 bg-black/75 hover:bg-black text-white text-xs px-2.5 py-1 rounded-md shadow flex items-center gap-1 font-medium'>
                                                        🔍 View Full
                                                    </span>
                                                </a>
                                            </div>
                                        ");
                                    }),

                                TextEntry::make('trade_license')
                                    ->label('Trade License Document')
                                    ->formatStateUsing(function ($state, User $record): HtmlString {
                                        $url = $record->trade_license_url;
                                        if (! $url || empty($state)) {
                                            return new HtmlString('<div class="p-6 bg-gray-50 dark:bg-gray-800/60 border border-dashed border-gray-300 dark:border-gray-700 rounded-xl text-center text-xs text-gray-400 font-medium">No Trade License Uploaded</div>');
                                        }

                                        $isPdf = str_ends_with(mb_strtolower((string) $state), '.pdf');
                                        if ($isPdf) {
                                            return new HtmlString("
                                                <div class='flex flex-col items-center justify-center p-6 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-900 rounded-xl text-center gap-2 h-44'>
                                                    <span class='text-4xl'>📄</span>
                                                    <span class='font-bold text-xs text-red-700 dark:text-red-400'>PDF Document</span>
                                                    <a href='{$url}' target='_blank' class='mt-2 inline-flex items-center gap-1.5 px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-medium shadow transition'>
                                                        Download / View PDF ↗
                                                    </a>
                                                </div>
                                            ");
                                        }

                                        return new HtmlString("
                                            <div class='flex flex-col gap-2'>
                                                <a href='{$url}' target='_blank' class='block group relative rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 hover:border-primary-500 transition shadow-sm bg-black/5'>
                                                    <img src='{$url}' alt='Trade License' class='w-full h-44 object-contain rounded-xl transition duration-300 group-hover:scale-105' />
                                                    <span class='absolute bottom-2 right-2 bg-black/75 hover:bg-black text-white text-xs px-2.5 py-1 rounded-md shadow flex items-center gap-1 font-medium'>
                                                        🔍 View Full
                                                    </span>
                                                </a>
                                            </div>
                                        ");
                                    }),
                            ]),
                    ])
                    ->collapsible(),

                // Row 4: System Information (Metadata & Timestamps)
                Section::make('System Information')
                    ->description('Account timestamps, verification history, and activity audit')
                    ->icon(Tabler::InfoCircle)
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Account Created')
                            ->icon(Tabler::CalendarPlus)
                            ->since()
                            ->tooltip(fn (User $record) => $record->created_at ? $record->created_at->format('M j, Y \a\t h:i A') : 'Unknown')
                            ->color('gray'),
                        TextEntry::make('updated_at')
                            ->label('Last Updated')
                            ->icon(Tabler::Refresh)
                            ->since()
                            ->tooltip(fn (User $record) => $record->updated_at ? $record->updated_at->format('M j, Y \a\t h:i A') : 'Never updated')
                            ->color('gray'),
                        TextEntry::make('email_verified_at')
                            ->label('Email Verified At')
                            ->icon(Tabler::CircleCheck)
                            ->since()
                            ->tooltip(fn (User $record) => $record->email_verified_at ? $record->email_verified_at->format('M j, Y \a\t h:i A') : 'Not verified yet')
                            ->placeholder('Email not verified yet')
                            ->color('success'),
                        TextEntry::make('deleted_at')
                            ->label('Account Status')
                            ->icon(Tabler::Shield)
                            ->state(fn (User $record) => $record->deleted_at ? 'Archived / Deleted' : 'Active Account')
                            ->badge()
                            ->color(fn (User $record) => $record->deleted_at ? 'danger' : 'success'),
                        TextEntry::make('is_ip_whitelist_enabled')
                            ->label('API IP Whitelist')
                            ->icon(Tabler::ShieldCheck)
                            ->badge()
                            ->state(fn (User $record): string => $record->is_ip_whitelist_enabled ? 'Enabled ('.count(preg_split('/[\s,]+/', mb_trim($record->api_ip_whitelist ?? ''), -1, PREG_SPLIT_NO_EMPTY)).' IPs)' : 'Disabled')
                            ->color(fn (User $record): string => $record->is_ip_whitelist_enabled ? 'success' : 'gray'),
                    ])
                    ->columns(['default' => 1, 'sm' => 2, 'lg' => 5])
                    ->collapsible(),
            ]);
    }
}
