<?php

declare(strict_types=1);

namespace App\Filament\User\Resources\Calling\Calls\Schemas;

use App\Enums\AudioApproval;
use App\Enums\AudioConversionStatus;
use App\Models\Caller;
use App\Rules\EnsureUserHasSufficientBalanceForCall;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use LaraZeus\Tabler\Tabler;
use Ysfkaya\FilamentPhoneInput\Forms\PhoneInput;

final class CallForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components(components: [
                Section::make('Call Configuration')
                    ->schema(components: [
                        Select::make('call_mode')
                            ->label('Call Type')
                            ->options([
                                'marketing' => 'Standard Voice Call (Audio Broadcast)',
                                'ivr' => 'Quick IVR Call (Interactive 1 / 2 Keypress)',
                            ])
                            ->default('marketing')
                            ->live()
                            ->prefixIcon(Tabler::Category)
                            ->columnSpanFull(),

                        Select::make('caller_id')
                            ->label('Caller ID')
                            ->relationship(
                                name: 'caller',
                                titleAttribute: 'caller_number',
                                modifyQueryUsing: function (Builder $query): Builder {
                                    return $query->scopes(['enabled'])
                                        ->whereHas('users', function (Builder $q) {
                                            $q->where('id', Auth::id());
                                        });
                                }
                            )
                            ->searchable(['caller_name', 'caller_number'])
                            ->preload()
                            ->required()
                            ->getOptionLabelFromRecordUsing(fn (Caller $caller) => $caller->name)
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

                        PhoneInput::make('phone_number')
                            ->label('Phone Number')
                            ->onlyCountries(['BD'])
                            ->defaultCountry('BD')
                            ->autoPlaceholder('off')
                            ->placeholder('01329646689')
                            ->helperText('Example: 01329646689')
                            ->required()
                            ->rules(['phone:BD'])
                            ->validationMessages([
                                'required' => 'Phone number is required.',
                                'phone' => 'Please enter a valid 11-digit phone number (e.g. 01329646689).',
                            ])
                            ->mutateStateForValidationUsing(fn ($state) => \App\Support\PhoneHelper::normalize($state) ?? $state)
                            ->dehydrateStateUsing(fn ($state) => \App\Support\PhoneHelper::normalize($state)),

                        Select::make('audio_id')
                            ->prefixIcon(Tabler::Music)
                            ->label('Voice Prompt / Audio')
                            ->relationship(
                                name: 'audio',
                                titleAttribute: 'title',
                                modifyQueryUsing: function (Builder $query) {
                                    return $query->where('approval', AudioApproval::Approved)
                                        ->where('conversion_status', AudioConversionStatus::Completed);
                                })
                            ->searchable()
                            ->preload()
                            ->required()
                            ->rules([
                                Rule::exists('audio', 'id')
                                    ->where('approval', AudioApproval::Approved)
                                    ->where('conversion_status', AudioConversionStatus::Completed)
                                    ->where('user_id', auth()->id()),
                                new EnsureUserHasSufficientBalanceForCall(),
                            ]),

                        DateTimePicker::make('scheduled_at')
                            ->label('Scheduled At')
                            ->prefixIcon(Tabler::CalendarTime)
                            ->minDate(now()->addMinutes(5))
                            ->maxDate(now()->addDays(30)),
                    ]),

                Section::make('Quick IVR Settings (Interactive Keypress Actions)')
                    ->icon(Tabler::PhoneCheck)
                    ->description('Configure response handling when recipient presses 1 or 2 on their phone keypad')
                    ->visible(fn (Get $get) => $get('call_mode') === 'ivr')
                    ->columns(2)
                    ->schema([
                        TextInput::make('key_1_label')
                            ->label('Key 1 Action Label')
                            ->default('Order Confirmed / Agree')
                            ->placeholder('e.g. Order Confirmed')
                            ->prefixIcon(Tabler::CircleNumber1)
                            ->required(fn (Get $get) => $get('call_mode') === 'ivr'),

                        TextInput::make('key_1_forward')
                            ->label('Key 1 Call Forwarding (Optional)')
                            ->placeholder('e.g. 01713252758')
                            ->prefixIcon(Tabler::PhoneOutgoing)
                            ->helperText('If provided, pressing 1 will immediately bridge call to this number.'),

                        TextInput::make('key_2_label')
                            ->label('Key 2 Action Label')
                            ->default('Order Cancelled / Disagree')
                            ->placeholder('e.g. Order Cancelled')
                            ->prefixIcon(Tabler::CircleNumber2)
                            ->required(fn (Get $get) => $get('call_mode') === 'ivr'),

                        TextInput::make('webhook_url')
                            ->label('Webhook URL (Optional)')
                            ->placeholder('https://your-website.com/api/order-webhook')
                            ->url()
                            ->prefixIcon(Tabler::Link)
                            ->helperText('Receive instant POST webhook when recipient presses a key.'),
                    ]),
            ]);
    }
}
