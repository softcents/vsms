<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\Campaigns\Schemas;

use App\Enums\AudioApproval;
use App\Enums\AudioConversionStatus;
use App\Models\Caller;
use App\Models\Campaign;
use App\Models\Group as GroupModel;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\HtmlString;
use LaraZeus\Tabler\Tabler;

final class CampaignForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make()
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('caller_id')
                                    ->label('Sender ID')
                                    ->prefixIcon(Tabler::Phone)
                                    ->relationship(
                                        name: 'caller',
                                        titleAttribute: 'caller_number',
                                        modifyQueryUsing: fn (Builder $query) => $query
                                            ->scopes(['enabled'])
                                            ->whereHas('users', fn (Builder $q) => $q->where('id', Auth::id()))
                                    )
                                    ->getOptionLabelFromRecordUsing(fn (Caller $record) => "{$record->caller_name} <{$record->caller_number}>")
                                    ->preload()
                                    ->searchable(['caller_name', 'caller_number'])
                                    ->native(false)
                                    ->required()
                                    ->default(function () {
                                        $userId = Auth::id();
                                        if (! $userId) {
                                            return null;
                                        }

                                        $callers = Caller::scopes(['enabled'])
                                            ->whereHas('users', fn (Builder $q) => $q->where('id', $userId))
                                            ->limit(2)
                                            ->pluck('id');

                                        return $callers->count() === 1 ? $callers->first() : null;
                                    }),

                                Select::make('source')
                                    ->label('Source')
                                    ->prefixIcon(Tabler::LayersLinked)
                                    ->options([
                                        'manual' => 'Manual',
                                        'file' => 'Upload (CSV / TXT / Excel)',
                                        'group' => 'Contact Group',
                                    ])
                                    ->default(fn (?Campaign $record) => $record?->group_id ? 'group' : ($record?->file_path ? 'file' : 'manual'))
                                    ->required()
                                    ->live()
                                    ->native(false),
                            ]),

                        Textarea::make('phone_numbers')
                            ->label('Phone Numbers')
                            ->placeholder("01700000000\n01800000000\n01900000000")
                            ->helperText('প্রতি লাইনে একটি করে অথবা কমা/স্পেস দিয়ে মোবাইল নম্বর লিখুন বা পেস্ট করুন।')
                            ->rows(5)
                            ->nullable()
                            ->required(fn (Get $get): bool => ($get('source') ?? 'manual') === 'manual')
                            ->visible(fn (Get $get): bool => ($get('source') ?? 'manual') === 'manual')
                            ->columnSpanFull(),

                        FileUpload::make('file_path')
                            ->label('Upload File (CSV / TXT / Excel)')
                            ->helperText('CSV, TXT অথবা Excel ফাইলে শুধু একটি কলামে নম্বরগুলো রাখুন (e.g. 01XXXXXXXXX বা 8801XXXXXXXXX).')
                            ->disk('public')
                            ->directory('campaign_files')
                            ->acceptedFileTypes([
                                'text/csv',
                                'text/plain',
                                'application/vnd.ms-excel',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                '.csv',
                                '.txt',
                                '.xlsx',
                                '.xls',
                            ])
                            ->nullable()
                            ->required(fn (Get $get): bool => $get('source') === 'file')
                            ->visible(fn (Get $get): bool => $get('source') === 'file')
                            ->columnSpanFull(),

                        Select::make('group_id')
                            ->prefixIcon(Tabler::AddressBook)
                            ->label('Contact Group')
                            ->relationship(
                                name: 'group',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn ($query) => $query->where('user_id', Auth::id())->whereHas('contacts')
                            )
                            ->getOptionLabelFromRecordUsing(function (GroupModel $record) {
                                $record->loadCount('contacts');

                                return $record->name.' ('.trans_choice(':count contact|:count contacts', $record->contacts_count).')';
                            })
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->required(fn (Get $get): bool => $get('source') === 'group')
                            ->visible(fn (Get $get): bool => $get('source') === 'group')
                            ->columnSpanFull(),

                        Grid::make(2)
                            ->schema([
                                Select::make('audio_id')
                                    ->prefixIcon(Tabler::Music)
                                    ->label('Audio Voice Clip')
                                    ->relationship(
                                        name: 'audio',
                                        titleAttribute: 'title',
                                        modifyQueryUsing: fn (Builder $query) => $query
                                            ->where('user_id', Auth::id())
                                            ->where('approval', AudioApproval::Approved)
                                            ->where('conversion_status', AudioConversionStatus::Completed)
                                    )
                                    ->getOptionLabelFromRecordUsing(fn ($record): string => "{$record->title} (".($record->duration ? round($record->duration).'s' : 'Audio').')')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->default(function () {
                                        $userId = Auth::id();
                                        if (! $userId) {
                                            return null;
                                        }

                                        $audios = \App\Models\Audio::where('user_id', $userId)
                                            ->where('approval', AudioApproval::Approved)
                                            ->where('conversion_status', AudioConversionStatus::Completed)
                                            ->limit(2)
                                            ->pluck('id');

                                        return $audios->count() === 1 ? $audios->first() : null;
                                    })
                                    ->native(false),

                                TextInput::make('title')
                                    ->label('Campaign Title')
                                    ->placeholder('Enter campaign title')
                                    ->required()
                                    ->maxLength(255)
                                    ->prefixIcon(Tabler::AlphabetLatin),
                            ]),

                        Textarea::make('description')
                            ->label('Campaign Description (Optional)')
                            ->placeholder('Enter campaign description or notes')
                            ->rows(2)
                            ->nullable()
                            ->columnSpanFull(),

                        Placeholder::make('btrc_notice')
                            ->label('')
                            ->content(new HtmlString('
                                <div class="rounded-xl border border-amber-300 bg-amber-50/90 p-4 text-amber-900 shadow-sm dark:border-amber-500/30 dark:bg-amber-950/40 dark:text-amber-200">
                                    <div class="flex items-center gap-2 font-bold text-amber-800 dark:text-amber-300">
                                        <svg class="h-5 w-5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span class="tracking-wide">BTRC NOTICE</span>
                                    </div>
                                    <p class="mt-1 text-sm font-medium leading-relaxed">
                                        বিটিআরসি (BTRC) নির্দেশনা: সরকারি নিয়মানুযায়ী সকল প্রকার প্রমোশনাল ও বাল্ক ভয়েস কল সকাল ৯:০০ টা হতে রাত ৮:০০ টার মধ্যে পরিচালনা করতে হবে।
                                    </p>
                                </div>
                            '))
                            ->columnSpanFull(),

                        Grid::make(1)
                            ->schema([
                                Radio::make('send_timing')
                                    ->label('Campaign Timing')
                                    ->options([
                                        'now' => 'Send Now (এখনই পাঠান)',
                                        'schedule' => 'Schedule for Later (পরে শিডিউল করুন)',
                                    ])
                                    ->default(fn (?Campaign $record) => $record?->scheduled_at ? 'schedule' : 'now')
                                    ->inline()
                                    ->live()
                                    ->required()
                                    ->columnSpanFull(),

                                DateTimePicker::make('scheduled_at')
                                    ->prefixIcon(Tabler::Calendar)
                                    ->label('Schedule Date & Time')
                                    ->placeholder('Select launch date and time')
                                    ->native(false)
                                    ->nullable()
                                    ->minDate(now()->addMinutes(2))
                                    ->maxDate(now()->addMonth())
                                    ->required(fn (Get $get): bool => $get('send_timing') === 'schedule')
                                    ->visible(fn (Get $get): bool => $get('send_timing') === 'schedule')
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }
}
