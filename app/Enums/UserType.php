<?php

declare(strict_types=1);

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;
use LaraZeus\Tabler\Tabler;

enum UserType: string implements HasColor, HasIcon, HasLabel
{
    case Admin = 'admin';
    case Sp = 'sp';
    case Ssp = 'ssp';
    case User = 'user';

    public function getLabel(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Sp => 'Reseller (SP)',
            self::Ssp => 'Sub-Reseller (SSP)',
            self::User => 'Customer',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Admin => 'danger',
            self::Sp => 'warning',
            self::Ssp => 'primary',
            self::User => 'info',
        };
    }

    public function getIcon(): Tabler
    {
        return match ($this) {
            self::Admin => Tabler::ShieldCheck,
            self::Sp => Tabler::BuildingStore,
            self::Ssp => Tabler::GitBranch,
            self::User => Tabler::User,
        };
    }
}
