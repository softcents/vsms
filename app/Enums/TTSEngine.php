<?php

declare(strict_types=1);

namespace App\Enums;

use BackedEnum;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use LaraZeus\Tabler\Tabler;

enum TTSEngine: string implements HasColor, HasIcon, HasLabel
{
    case Azure = 'azure';
    case Google = 'google';
    case ElevenLabs = 'elevenlabs';
    case Frolax = 'frolax';

    public function getLabel(): string
    {
        return match ($this) {
            self::Azure => 'Microsoft Azure Speech',
            self::Google => 'Google Cloud Text-to-Speech',
            self::ElevenLabs => 'ElevenLabs AI Voice',
            self::Frolax => 'Frolax TTS',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Azure => 'primary',
            self::Google => 'warning',
            self::ElevenLabs => 'danger',
            self::Frolax => 'success',
        };
    }

    public function getIcon(): BackedEnum
    {
        return match ($this) {
            self::Azure => Tabler::BrandWindows,
            self::Google => Tabler::BrandGoogle,
            self::ElevenLabs => Tabler::Microphone,
            self::Frolax => Tabler::Server,
        };
    }
}
