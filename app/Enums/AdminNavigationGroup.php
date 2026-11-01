<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum AdminNavigationGroup: string implements HasLabel
{
    case Users = 'users';
    case Calling = 'calling';
    case Telephony = 'telephony';
    case Audience = 'audience';
    case Finance = 'finance';
    case Support = 'support';
    case TextToSpeech = 'text-to-speech';
    case Reports = 'reports';
    case Settings = 'settings';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::Users => 'Users & Resellers',
            self::Calling => 'Voice & Campaigns',
            self::Telephony => 'SIP & Telephony',
            self::Audience => 'Contacts & Lists',
            self::Finance => 'Billing & Finance',
            self::Support => 'Support & Notices',
            self::TextToSpeech => 'Text to Speech (TTS)',
            self::Reports => 'Reports & Analytics',
            self::Settings => 'System Settings',
        };
    }
}
