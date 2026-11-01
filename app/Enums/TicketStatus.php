<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use LaraZeus\Tabler\Tabler;

enum TicketStatus: string implements HasColor, HasIcon, HasLabel
{
    case Open = 'open';
    case InProgress = 'in_progress';
    case Answered = 'answered';
    case Resolved = 'resolved';
    case Closed = 'closed';

    public function getLabel(): string
    {
        return match ($this) {
            self::Open => 'Open',
            self::InProgress => 'In Progress',
            self::Answered => 'Answered',
            self::Resolved => 'Resolved',
            self::Closed => 'Closed',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Open => 'warning',
            self::InProgress => 'info',
            self::Answered => 'primary',
            self::Resolved => 'success',
            self::Closed => 'gray',
        };
    }

    public function getIcon(): Tabler
    {
        return match ($this) {
            self::Open => Tabler::AlertCircle,
            self::InProgress => Tabler::ClockHour4,
            self::Answered => Tabler::MessageCheck,
            self::Resolved => Tabler::CircleCheck,
            self::Closed => Tabler::Lock,
        };
    }
}
