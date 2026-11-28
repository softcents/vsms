<?php

declare(strict_types=1);

namespace App\Support;

final class PhoneHelper
{
    /**
     * Bengali digit characters mapped to English digits.
     */
    private const array BENGALI_DIGITS = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];

    private const array ENGLISH_DIGITS = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];

    /**
     * Regex matching any BD mobile number with any prefix variation:
     * - +880, 880, 00880, 8800, +8800, 880880, +880880, 88880, 88, 0, or no prefix.
     * Captures the 10-digit core: 1[3-9]\d{8}.
     */
    private const string BD_MOBILE_REGEX = '/^(?:00)?(?:880?|88)?(?:880?|88)?0*(1[3-9]\d{8})$/';

    /**
     * Normalize any Bangladeshi phone number input into standard format.
     *
     * @param  string|null  $raw  The raw input string
     * @param  string  $format  Target format: 'e164' (+8801...), '880' (8801...), 'local' (01...), 'national' (1...)
     * @return string|null Formatted number or null if invalid
     */
    public static function normalize(?string $raw, string $format = 'e164'): ?string
    {
        if ($raw === null) {
            return null;
        }

        $raw = mb_trim($raw);
        if ($raw === '' || in_array($raw, ['+', '+88', '+880', '88', '880', '0'], true)) {
            return null;
        }

        // Convert Bengali numerals to ASCII digits
        $converted = str_replace(self::BENGALI_DIGITS, self::ENGLISH_DIGITS, $raw);

        // Strip everything except ASCII digits
        $digits = preg_replace('/[^\d]/', '', $converted);
        if (empty($digits)) {
            return null;
        }

        // Match against BD mobile number regex
        if (! preg_match(self::BD_MOBILE_REGEX, $digits, $matches)) {
            return null;
        }

        $core = $matches[1]; // 10 digits starting with 1[3-9]

        return match ($format) {
            '880' => '880'.$core,
            'local' => '0'.$core,
            'national' => $core,
            default => '+880'.$core, // E.164
        };
    }

    /**
     * Check if a given string resolves to a valid Bangladeshi mobile number.
     */
    public static function isValidBd(?string $raw): bool
    {
        return self::normalize($raw) !== null;
    }

    /**
     * Convert Bengali digits in a string to English digits.
     */
    public static function cleanBengali(string $value): string
    {
        return str_replace(self::BENGALI_DIGITS, self::ENGLISH_DIGITS, $value);
    }

    /**
     * Determine the mobile operator code (gp, robi, bl, teletalk, airtel) from phone number.
     */
    public static function getOperator(?string $raw): ?string
    {
        $local = self::normalize($raw, 'local');
        if (! $local) {
            return null;
        }

        $prefix = mb_substr($local, 0, 3);

        return match ($prefix) {
            '017', '013' => 'gp',
            '018' => 'robi',
            '019', '014' => 'bl',
            '015' => 'teletalk',
            '016' => 'airtel',
            default => null,
        };
    }

    /**
     * Get human-readable operator brand name.
     */
    public static function getOperatorName(?string $raw): ?string
    {
        $op = self::getOperator($raw);

        return match ($op) {
            'gp' => 'Grameenphone',
            'robi' => 'Robi',
            'bl' => 'Banglalink',
            'teletalk' => 'Teletalk',
            'airtel' => 'Airtel',
            default => null,
        };
    }
}
