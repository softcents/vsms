<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;
use Illuminate\Contracts\Support\Htmlable;

enum UserNavigationGroup: string implements HasLabel
{
    case Calling = 'calling';
    case Sip = 'sip';
    case Audience = 'audience';
    case Reports = 'reports';
    case Finance = 'finance';
    case Support = 'support';
    case Settings = 'settings';
    case Developers = 'developers';

    public function getLabel(): string|Htmlable|null
    {
        return match ($this) {
            self::Calling => 'Voice Broadcast',
            self::Sip => 'SIP & Caller IDs',
            self::Audience => 'Contacts & Lists',
            self::Reports => 'Reports & Analytics',
            self::Finance => 'Billing & Wallet',
            self::Support => 'Support & Help',
            self::Settings, self::Developers => 'API & Settings',
        };
    }
}
