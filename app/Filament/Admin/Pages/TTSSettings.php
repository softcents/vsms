<?php

declare(strict_types=1);

namespace App\Filament\Admin\Pages;

use App\Enums\AdminNavigationGroup;
use App\Enums\TTSEngine;
use App\Settings\TTSSetting;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use LaraZeus\Tabler\Tabler;
use UnitEnum;

final class TTSSettings extends SettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Tabler::Microphone;

    protected static string|UnitEnum|null $navigationGroup = AdminNavigationGroup::TextToSpeech;

    protected static string $settings = TTSSetting::class;

    protected static ?string $navigationLabel = 'TTS Settings';

    protected static ?string $title = 'TTS Settings';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'settings/tts';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        Select::make('engine')
                            ->label('TTS Engine')
                            ->options(TTSEngine::class)
                            ->default(TTSEngine::Azure)
                            ->searchable()
                            ->selectablePlaceholder(false)
                            ->required(),
                    ]),
            ]);
    }
}
