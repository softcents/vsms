<?php

declare(strict_types=1);

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

final class SignupBonusSetting extends Settings
{
    public bool $enabled = false;

    public float $amount = 0.0;

    public ?string $starts_at = null;

    public ?string $ends_at = null;

    public int $validity_days = 0;

    public static function group(): string
    {
        return 'signup_bonus';
    }
}
