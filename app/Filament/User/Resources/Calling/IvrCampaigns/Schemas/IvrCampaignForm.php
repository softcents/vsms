<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\IvrCampaigns\Schemas;

use App\Enums\AudioApproval;
use App\Enums\AudioConversionStatus;
use App\Enums\TTSArtistGender;
use App\Models\Audio;
use App\Models\Caller;
use App\Models\Group as GroupModel;
use App\Models\TTSArtist;
use App\Models\TTSLanguage;
use App\Settings\TTSSetting;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use LaraZeus\Tabler\Tabler;

final class IvrCampaignForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make()
                    ->columnSpan(['lg' => 2])
                    ->schema([
                        Section::make('Campaign Details')
                            ->icon(Tabler::Ad2)
                            ->schema([
                                TextInput::make('title')
                                    ->label('Campaign Title')
                                    ->placeholder('e.g. Order Confirmation #101 / Feedback Survey')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpanFull()
                                    ->prefixIcon(Tabler::AlphabetLatin),

                                Select::make('type')
                                    ->label('Campaign Purpose')
                                    ->prefixIcon(Tabler::Category)
                                    ->options([
                                        'order_confirm' => 'Order Confirmation (e-Commerce)',
                                        'survey' => 'Customer Survey / Feedback',
                                        'custom' => 'Custom Interactive IVR',
                                    ])
                                    ->default('order_confirm')
                                    ->required(),

                                Textarea::make('description')
                                    ->label('Campaign Description')
                                    ->placeholder('Optional notes or description')
                                    ->rows(2)
                                    ->columnSpanFull(),
                            ]),

                        Section::make('Voice Prompt (Audio)')
                            ->icon(Tabler::Microphone)
                            ->description('Provide the audio prompt callers will hear')
                            ->schema([
                                Radio::make('audio_mode')
                                    ->label('Prompt Method')
                                    ->options([
                                        'upload' => 'Audio File (Select library audio or upload file)',
                                        'prompt' => 'Text-to-Speech (Type prompt text for AI voice)',
                                    ])
                                    ->default('upload')
                                    ->live()
                                    ->columnSpanFull(),

                                Group::make()
                                    ->visible(fn (Get $get) => $get('audio_mode') === 'upload' || ! $get('audio_mode'))
                                    ->columnSpanFull()
                                    ->schema([
                                        Select::make('audio_id')
                                            ->prefixIcon(Tabler::Music)
                                            ->label('Select from Audio Library')
                                            ->relationship(
                                                name: 'audio',
                                                titleAttribute: 'title',
                                                modifyQueryUsing: fn (Builder $query) => $query
                                                    ->where('user_id', Auth::id())
                                                    ->where('approval', AudioApproval::Approved)
                                                    ->where('conversion_status', AudioConversionStatus::Completed)
                                            )
                                            ->searchable()
                                            ->preload()
                                            ->helperText('Choose an approved audio file from your library, or upload a new audio file below.'),

                                        FileUpload::make('audio_file')
                                            ->label('Or Upload New Audio File')
                                            ->directory('audios/originals')
                                            ->disk(config('filesystems.default'))
                                            ->acceptedFileTypes(['audio/*'])
                                            ->maxSize(10240)
                                            ->helperText('Accepts MP3, WAV, AAC (up to 10MB). Automatically converted for telephony.')
                                            ->columnSpanFull(),
                                    ]),

                                Group::make()
                                    ->visible(fn (Get $get) => $get('audio_mode') === 'prompt')
                                    ->columnSpanFull()
                                    ->schema([
                                        Textarea::make('prompt_text')
                                            ->label('Voice Prompt Script')
                                            ->placeholder('e.g. Welcome to our service. Press 1 to confirm your order, or press 2 to cancel.')
                                            ->rows(4)
                                            ->columnSpanFull()
                                            ->required(fn (Get $get) => $get('audio_mode') === 'prompt'),

                                        Select::make('tts_engine')
                                            ->label('Voice Engine / Provider')
                                            ->prefixIcon(Tabler::Cpu)
                                            ->options([
                                                'azure' => 'Microsoft Azure Speech',
                                                'google' => 'Google Cloud Text-to-Speech',
                                                'elevenlabs' => 'ElevenLabs AI Voice',
                                            ])
                                            ->default(fn () => Auth::user()?->ttsSetting?->default_engine ?: 'azure')
                                            ->live()
                                            ->dehydrated(false)
                                            ->afterStateUpdated(function (Set $set) {
                                                $set('language_id', null);
                                                $set('gender', null);
                                                $set('tts_artist_id', null);
                                            })
                                            ->helperText('Uses your configured API key from TTS Settings, or system default.'),

                                        Select::make('language_id')
                                            ->label('TTS Language')
                                            ->prefixIcon(Tabler::Language)
                                            ->options(function (Get $get) {
                                                $engine = $get('tts_engine') ?: (Auth::user()?->ttsSetting?->default_engine ?: 'azure');
                                                return TTSLanguage::scopes(['enabled'])
                                                    ->where('engine', $engine)
                                                    ->pluck('name', 'id');
                                            })
                                            ->searchable()
                                            ->preload()
                                            ->live()
                                            ->dehydrated(false)
                                            ->afterStateUpdated(function (Set $set) {
                                                $set('gender', null);
                                                $set('tts_artist_id', null);
                                            })
                                            ->required(fn (Get $get) => $get('audio_mode') === 'prompt'),

                                        Select::make('gender')
                                            ->label('Voice Gender')
                                            ->prefixIcon(Tabler::Man)
                                            ->options(TTSArtistGender::class)
                                            ->live()
                                            ->dehydrated(false)
                                            ->afterStateUpdated(fn (Set $set) => $set('tts_artist_id', null))
                                            ->required(fn (Get $get) => $get('audio_mode') === 'prompt'),

                                        Select::make('tts_artist_id')
                                            ->label('Voice Artist')
                                            ->prefixIcon(Tabler::Microphone)
                                            ->options(fn (Get $get) => TTSArtist::scopes(['enabled'])
                                                ->where('tts_language_id', $get('language_id'))
                                                ->where('gender', $get('gender'))
                                                ->pluck('name', 'id'))
                                            ->searchable()
                                            ->preload()
                                            ->visible(fn (Get $get) => $get('language_id') && $get('gender'))
                                            ->required(fn (Get $get) => $get('audio_mode') === 'prompt'),
                                    ]),
                            ]),

                        Section::make('Interactive DTMF Key Configuration')
                            ->icon(Tabler::Dialpad)
                            ->description('Configure caller keypad responses (0-9, *, #) with custom labels and actions')
                            ->schema([
                                Repeater::make('key_actions')
                                    ->label('Configured Keys')
                                    ->default([
                                        ['key' => '1', 'label' => 'Order Confirmed', 'action' => 'confirm', 'forward_to' => null],
                                        ['key' => '2', 'label' => 'Order Cancelled', 'action' => 'cancel', 'forward_to' => null],
                                    ])
                                    ->schema([
                                        Select::make('key')
                                            ->label('DTMF Key')
                                            ->options([
                                                '1' => 'Key 1',
                                                '2' => 'Key 2',
                                                '3' => 'Key 3',
                                                '4' => 'Key 4',
                                                '5' => 'Key 5',
                                                '6' => 'Key 6',
                                                '7' => 'Key 7',
                                                '8' => 'Key 8',
                                                '9' => 'Key 9',
                                                '0' => 'Key 0',
                                                '*' => 'Key * (Star)',
                                                '#' => 'Key # (Hash)',
                                            ])
                                            ->required(),

                                        TextInput::make('label')
                                            ->label('Action Label')
                                            ->placeholder('e.g. Confirmed, Cancelled, 5 Star')
                                            ->required(),

                                        Select::make('action')
                                            ->label('Behavior / Action')
                                            ->options([
                                                'confirm' => 'Confirm Order / Yes',
                                                'cancel' => 'Cancel Order / No',
                                                'transfer' => 'Forward to External Mobile Phone',
                                                'extension' => 'Transfer to SIP Extension (with Mobile Failover)',
                                                'rating' => 'Rating / Score (1-5)',
                                                'custom' => 'Custom Response Record',
                                            ])
                                            ->default('confirm')
                                            ->live(),

                                        Select::make('extension_number')
                                            ->label('Choose SIP Extension')
                                            ->options(fn () => \App\Models\SipAccount::where('user_id', \Illuminate\Support\Facades\Auth::id())->pluck('sip_username', 'sip_username'))
                                            ->placeholder('Select extension (e.g. 1001)')
                                            ->visible(fn (Get $get) => $get('action') === 'extension')
                                            ->afterStateUpdated(fn (Set $set, $state) => $set('forward_to', $state))
                                            ->live(),

                                        TextInput::make('forward_to')
                                            ->label('Forward / Destination Number')
                                            ->placeholder('e.g. 01713252758 or 1001')
                                            ->tel()
                                            ->visible(fn (Get $get) => in_array($get('action'), ['transfer', 'extension'], true)),
                                    ])
                                    ->columns(3)
                                    ->addActionLabel('Add Another DTMF Key')
                                    ->collapsible()
                                    ->columnSpanFull(),
                            ]),
                    ]),

                Group::make()
                    ->columnSpan(['lg' => 1])
                    ->schema([
                        Section::make('Settings')
                            ->icon(Tabler::Settings)
                            ->schema([
                                Select::make('caller_id')
                                    ->label('Caller ID (Number)')
                                    ->prefixIcon(Tabler::Phone)
                                    ->relationship(
                                        name: 'caller',
                                        titleAttribute: 'caller_number',
                                        modifyQueryUsing: fn (Builder $query) => $query
                                            ->scopes(['enabled'])
                                            ->whereHas('users', fn (Builder $q) => $q->where('id', Auth::id()))
                                    )
                                    ->getOptionLabelFromRecordUsing(fn (Caller $record) => "{$record->name} ({$record->caller_number})")
                                    ->preload()
                                    ->searchable(['caller_name', 'caller_number'])
                                    ->native(false)
                                    ->required()
                                    ->default(function () {
                                        $userId = Auth::id();
                                        if (! $userId) {
                                            return null;
                                        }

                                        $callers = Caller::scopes(["enabled"])
                                            ->whereHas("users", fn (Builder $q) => $q->where("id", $userId))
                                            ->limit(2)
                                            ->pluck("id");

                                        return $callers->count() === 1 ? $callers->first() : null;
                                    }),

                                Select::make('group_id')
                                    ->prefixIcon(Tabler::AddressBook)
                                    ->label('Target Contact Group')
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
                                    ->required(),

                                TextInput::make('timeout_seconds')
                                    ->label('Keypress Wait Timeout')
                                    ->numeric()
                                    ->default(8)
                                    ->suffix('seconds')
                                    ->helperText('Seconds to wait for caller keypress after voice prompt ends.')
                                    ->minValue(3)
                                    ->maxValue(30)
                                    ->required(),

                                DateTimePicker::make('scheduled_at')
                                    ->prefixIcon(Tabler::Calendar)
                                    ->label('Launch Schedule')
                                    ->placeholder('Leave empty to launch immediately')
                                    ->helperText('Leave empty to start calling immediately')
                                    ->native(false)
                                    ->minDate(now()->addMinutes(5))
                                    ->maxDate(now()->addMonth()),
                            ]),

                        Section::make('Webhook Integration')
                            ->icon(Tabler::Webhook)
                            ->description('Receive live DTMF key responses directly on your server or CRM')
                            ->schema([
                                TextInput::make('webhook_url')
                                    ->label('Webhook URL')
                                    ->placeholder('https://your-shop.com/api/ivr-response')
                                    ->url()
                                    ->prefixIcon(Tabler::Link)
                                    ->columnSpanFull()
                                    ->helperText('We will send a POST request with order status and caller keypress immediately.'),

                                TextInput::make('webhook_secret')
                                    ->label('Webhook Secret')
                                    ->placeholder('Optional verification secret')
                                    ->password()
                                    ->revealable()
                                    ->prefixIcon(Tabler::Key)
                                    ->columnSpanFull()
                                    ->helperText('Used to sign the payload header with HMAC-SHA256.'),
                            ]),
                    ]),
            ]);
    }
}
