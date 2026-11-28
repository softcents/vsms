<?php

declare(strict_types=1);

namespace App\Casts;

use App\Support\PhoneHelper;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Propaganistas\LaravelPhone\PhoneNumber;
use Throwable;

final class BdPhoneNumberCast implements CastsAttributes
{
    /**
     * Cast the given value from the database to a PhoneNumber object.
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        if (! $value) {
            return null;
        }

        try {
            return new PhoneNumber((string) $value, 'BD');
        } catch (Throwable) {
            return (string) $value;
        }
    }

    /**
     * Prepare the given value for storage in the database in E.164 format.
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        $raw = (string) $value;
        $normalized = PhoneHelper::normalize($raw, 'e164');

        return $normalized ?? $raw;
    }
}
