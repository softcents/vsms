<?php

declare(strict_types=1);

namespace App\Filament\Sp\Resources\Customers\Schemas;

use App\Models\User;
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
                Section::make('Customer Information')
                    ->icon(Tabler::UserCircle)
                    ->columns([
                        'default' => 1,
                        'sm' => 2,
                        'lg' => 3,
                    ])
                    ->schema([
                        TextEntry::make('id')->label('User ID')->prefix('#')->badge()->color('gray')->copyable(),
                        TextEntry::make('username')->label('User Name (Identity)')->prefix('@')->badge()->color('primary')->copyable(),
                        TextEntry::make('name')->label('Full Name')->weight('bold'),
                        TextEntry::make('type')
                            ->label('Account Role')
                            ->badge(),
                        TextEntry::make('company_name')->label('Company / Business')->placeholder('Personal / Individual'),
                        TextEntry::make('email')->label('Email')->copyable(),
                        TextEntry::make('phone')->label('Phone')->copyable(),
                        TextEntry::make('balance')->label('Current Balance')->money('BDT')->badge()->color('success'),
                        TextEntry::make('tariffPlan.name')->label('Tariff Plan')->badge()->color('info')->default('Standard Plan'),
                        TextEntry::make('effective_pulse_rate')->label('Pulse Rate')->formatStateUsing(fn ($record) => 'BDT ' . number_format((float) $record->effective_pulse_rate, 4)),
                        TextEntry::make('effective_pulse_duration')->label('Pulse Duration')->suffix(' seconds'),
                        TextEntry::make('status')->label('Approval Status')->badge(),
                        TextEntry::make('created_at')->label('Registered At')->dateTime(),
                    ]),

                Section::make('KYC Identity & Business Documents')
                    ->description('Review customer applicant photo, National ID, and Trade License')
                    ->icon(Tabler::Id)
                    ->schema([
                        Grid::make([
                            'default' => 1,
                            'sm' => 2,
                            'lg' => 4,
                        ])
                            ->schema([
                                TextEntry::make('user_photo')
                                    ->label('Applicant Photo')
                                    ->formatStateUsing(function ($state, User $record): HtmlString {
                                        $url = $record->user_photo_url;
                                        if (! $url) {
                                            return new HtmlString('<div class="p-3 bg-gray-100 dark:bg-gray-800 rounded text-center text-xs text-gray-400">None</div>');
                                        }

                                        return new HtmlString("<a href='{$url}' target='_blank' class='block rounded border overflow-hidden shadow-sm bg-black/5'><img src='{$url}' class='w-full max-h-48 object-contain' /></a>");
                                    }),

                                TextEntry::make('front_nid')
                                    ->label('Front Side of NID')
                                    ->formatStateUsing(function ($state, User $record): HtmlString {
                                        $url = $record->front_nid_url;
                                        if (! $url) {
                                            return new HtmlString('<div class="p-3 bg-gray-100 dark:bg-gray-800 rounded text-center text-xs text-gray-400">None</div>');
                                        }

                                        return new HtmlString("<a href='{$url}' target='_blank' class='block rounded border overflow-hidden shadow-sm bg-black/5'><img src='{$url}' class='w-full max-h-48 object-contain' /></a>");
                                    }),

                                TextEntry::make('back_nid')
                                    ->label('Back Side of NID')
                                    ->formatStateUsing(function ($state, User $record): HtmlString {
                                        $url = $record->back_nid_url;
                                        if (! $url) {
                                            return new HtmlString('<div class="p-3 bg-gray-100 dark:bg-gray-800 rounded text-center text-xs text-gray-400">None</div>');
                                        }

                                        return new HtmlString("<a href='{$url}' target='_blank' class='block rounded border overflow-hidden shadow-sm bg-black/5'><img src='{$url}' class='w-full max-h-48 object-contain' /></a>");
                                    }),

                                TextEntry::make('trade_license')
                                    ->label('Trade License')
                                    ->formatStateUsing(function ($state, User $record): HtmlString {
                                        $url = $record->trade_license_url;
                                        if (! $url) {
                                            return new HtmlString('<div class="p-3 bg-gray-100 dark:bg-gray-800 rounded text-center text-xs text-gray-400">Not Uploaded</div>');
                                        }

                                        $isPdf = str_ends_with(strtolower((string) $record->trade_license), '.pdf');
                                        if ($isPdf) {
                                            return new HtmlString("<div class='p-4 bg-red-50 dark:bg-red-950/30 border border-red-200 dark:border-red-900 rounded text-center'><a href='{$url}' target='_blank' class='text-xs font-bold text-red-600 hover:underline'>📄 View Trade License (PDF)</a></div>");
                                        }

                                        return new HtmlString("<a href='{$url}' target='_blank' class='block rounded border overflow-hidden shadow-sm bg-black/5'><img src='{$url}' class='w-full max-h-48 object-contain' /></a>");
                                    }),
                            ]),
                    ]),
            ]);
    }
}
