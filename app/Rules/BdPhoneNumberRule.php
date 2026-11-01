<?php

declare(strict_types=1);

namespace App\Rules;

use App\Support\PhoneHelper;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

final class BdPhoneNumberRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null || $value === '') {
            return;
        }

        if (! PhoneHelper::isValidBd((string) $value)) {
            $fail('Please enter a valid 11-digit Bangladeshi phone number (e.g. 01712345678).');
        }
    }
}
