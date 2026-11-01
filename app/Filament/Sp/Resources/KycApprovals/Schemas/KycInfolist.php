<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\KycApprovals\Schemas;

use App\Models\User;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;
use LaraZeus\Tabler\Tabler;

final class KycInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Applicant Photo & Identity Verification')
                    ->description('Review the applicant face photo, National ID, and corporate documents.')
                    ->icon(Tabler::Id)
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                TextEntry::make('user_photo')
                                    ->label('Applicant Photo (Profile Pic)')
                                    ->formatStateUsing(function ($state, User $record): HtmlString {
                                        $url = $record->user_photo_url;
                                        if (! $url) {
                                            return new HtmlString('<div class="p-4 bg-gray-100 dark:bg-gray-800 rounded-lg text-center text-xs text-gray-400">No Photo Uploaded</div>');
                                        }

                                        return new HtmlString("
                                            <div class='flex flex-col gap-2'>
                                                <a href='{$url}' target='_blank' class='block group relative rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 hover:border-primary-500 transition shadow-sm bg-black/5'>
                                                    <img src='{$url}' alt='Applicant Photo' class='w-full max-h-60 object-contain rounded-lg transition group-hover:scale-105' />
                                                    <span class='absolute bottom-2 right-2 bg-black/75 hover:bg-black text-white text-xs px-2 py-0.5 rounded shadow'>
                                                        🔍 Zoom
                                                    </span>
                                                </a>
                                            </div>
                                        ");
                                    }),

                                TextEntry::make('front_nid')
                                    ->label('Front Side of NID')
                                    ->formatStateUsing(function ($state, User $record): HtmlString {
                                        $url = $record->front_nid_url;
                                        if (! $url) {
                                            return new HtmlString('<div class="p-4 bg-gray-100 dark:bg-gray-800 rounded-lg text-center text-xs text-gray-400">No Front NID</div>');
                                        }

                                        return new HtmlString("
                                            <div class='flex flex-col gap-2'>
                                                <a href='{$url}' target='_blank' class='block group relative rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 hover:border-primary-500 transition shadow-sm bg-black/5'>
                                                    <img src='{$url}' alt='Front NID' class='w-full max-h-60 object-contain rounded-lg transition group-hover:scale-105' />
                                                    <span class='absolute bottom-2 right-2 bg-black/75 hover:bg-black text-white text-xs px-2 py-0.5 rounded shadow'>
                                                        🔍 Zoom
                                                    </span>
                                                </a>
                                            </div>
                                        ");
                                    }),

                                TextEntry::make('back_nid')
                                    ->label('Back Side of NID')
                                    ->formatStateUsing(function ($state, User $record): HtmlString {
                                        $url = $record->back_nid_url;
                                        if (! $url) {
                                            return new HtmlString('<div class="p-4 bg-gray-100 dark:bg-gray-800 rounded-lg text-center text-xs text-gray-400">No Back NID</div>');
                                        }

                                        return new HtmlString("
                                            <div class='flex flex-col gap-2'>
                                                <a href='{$url}' target='_blank' class='block group relative rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 hover:border-primary-500 transition shadow-sm bg-black/5'>
                                                    <img src='{$url}' alt='Back NID' class='w-full max-h-60 object-contain rounded-lg transition group-hover:scale-105' />
                                                    <span class='absolute bottom-2 right-2 bg-black/75 hover:bg-black text-white text-xs px-2 py-0.5 rounded shadow'>
                                                        🔍 Zoom
                                                    </span>
                                                </a>
                                            </div>
                                        ");
                                    }),

                                TextEntry::make('trade_license')
                                    ->label('Trade License (Business)')
                                    ->formatStateUsing(function ($state, User $record): HtmlString {
                                        $url = $record->trade_license_url;
                                        if (! $url) {
                                            return new HtmlString('<div class="p-4 bg-gray-100 dark:bg-gray-800 rounded-lg text-center text-xs text-gray-400">Not Uploaded (Personal)</div>');
                                        }

                                        $isPdf = str_ends_with(strtolower((string) $record->trade_license), '.pdf');
                                        if ($isPdf) {
                                            return new HtmlString("
                                                <div class='flex flex-col items-center justify-center p-6 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-900 rounded-lg text-center gap-2'>
                                                    <span class='text-3xl'>📄</span>
                                                    <span class='font-bold text-xs text-red-700 dark:text-red-400'>PDF Document</span>
                                                    <a href='{$url}' target='_blank' class='bg-red-600 hover:bg-red-700 text-white text-xs px-3 py-1.5 rounded shadow inline-flex items-center gap-1 font-medium'>
                                                        View / Download PDF
                                                    </a>
                                                </div>
                                            ");
                                        }

                                        return new HtmlString("
                                            <div class='flex flex-col gap-2'>
                                                <a href='{$url}' target='_blank' class='block group relative rounded-lg overflow-hidden border border-gray-200 dark:border-gray-700 hover:border-primary-500 transition shadow-sm bg-black/5'>
                                                    <img src='{$url}' alt='Trade License' class='w-full max-h-60 object-contain rounded-lg transition group-hover:scale-105' />
                                                    <span class='absolute bottom-2 right-2 bg-black/75 hover:bg-black text-white text-xs px-2 py-0.5 rounded shadow'>
                                                        🔍 Open Full
                                                    </span>
                                                </a>
                                            </div>
                                        ");
                                    }),
                            ]),
                    ]),

                Section::make('Applicant Information')
                    ->icon(Tabler::UserCircle)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('id')->label('User ID')->prefix('#')->badge()->color('gray')->copyable(),
                        TextEntry::make('username')->label('User Name (Identity)')->prefix('@')->badge()->color('primary')->copyable(),
                        TextEntry::make('name')->label('Full Name')->weight('bold'),
                        TextEntry::make('company_name')->label('Company / Organization')->placeholder('Personal / Individual'),
                        TextEntry::make('phone')->label('Phone Number')->copyable(),
                        TextEntry::make('email')->label('Email Address')->copyable(),
                        TextEntry::make('status')
                            ->label('KYC Status')
                            ->badge(),
                        TextEntry::make('tariffPlan.name')->label('Assigned Tariff Plan')->badge()->color('info')->default('Standard Plan'),
                        TextEntry::make('effective_pulse_rate')->label('Call Rate')->formatStateUsing(fn ($record) => 'BDT ' . number_format((float) $record->effective_pulse_rate, 4) . ' / ' . $record->effective_pulse_duration . 's'),
                        TextEntry::make('created_at')->label('Registration Date')->dateTime(),
                    ]),
            ]);
    }
}
