<?php

use App\Repositories\Interfaces\ConfigurationRepositoryInterface;

function settings(string $key, $default = null): ?string
{
    $settings = cacheRemember("settings", function () {
        return app(ConfigurationRepositoryInterface::class)->getSettings();
    });

    return $settings->where("key", $key)->first()->value ?? $default;
}

function settingsGroup(string $group): \Illuminate\Database\Eloquent\Collection
{
    $settings = cacheRemember("settings", function () {
        return app(ConfigurationRepositoryInterface::class)->getSettings();
    });

    return $settings->where("group", $group)->get();
}

function generateOtp()
{
    $otp = mt_rand(1000,9999);
    if (config("core.otp.fixed_mode")) {
        $otp = 1234;
    }
    return $otp;
}

function getIfSet($data, $key, $default = null)
{
    return $data[$key] ?? $default;
}

function getLocalizedKey($model, string $column, $locale = null)
{
    if (!$model) {
        return '';
    }

    $locale = $locale ?? app()->getLocale();

    return $model[$column . '_' . $locale] ?? $model[$column];
}


/**
 * Parse various input types to boolean values
 *
 * @param mixed $var The variable to convert to boolean
 * @param bool $strict Whether to use strict mode (throws exception for ambiguous values)
 * @return bool
 * @throws InvalidArgumentException When strict mode is enabled and value is ambiguous
 */
function parseToBool($var, bool $strict = false): bool
{
    // Handle null
    if ($var === null) {
        return false;
    }

    // Handle boolean (already boolean)
    if (is_bool($var)) {
        return $var;
    }

    // Handle integers
    if (is_int($var)) {
        return $var !== 0;
    }

    // Handle floats
    if (is_float($var)) {
        return $var !== 0.0;
    }

    // Handle strings
    if (is_string($var)) {
        $normalized = strtolower(trim($var));

        // Empty string
        if ($normalized === '') {
            return false;
        }

        // Truthy string values
        $truthyValues = [
            'true',
            'yes',
            'y',
            'on',
            '1',
            'success',
            'ok',
            'okay',
            'enabled',
            'enable',
            'active',
            'activate'
        ];

        if (in_array($normalized, $truthyValues, true)) {
            return true;
        }

        // Falsy string values
        $falsyValues = [
            'false',
            'no',
            'n',
            'off',
            '0',
            'fail',
            'failed',
            'error',
            'disabled',
            'disable',
            'inactive',
            'deactivate'
        ];

        if (in_array($normalized, $falsyValues, true)) {
            return false;
        }

        // Numeric strings
        if (is_numeric($normalized)) {
            return (float)$normalized !== 0.0;
        }

        // If strict mode is enabled, throw exception for ambiguous values
        if ($strict) {
            throw new InvalidArgumentException("Cannot convert ambiguous string '{$var}' to boolean");
        }

        // In non-strict mode, non-empty strings are truthy (except explicitly falsy ones)
        return true;
    }

    // Handle arrays
    if (is_array($var)) {
        return !empty($var);
    }

    // Handle objects
    if (is_object($var)) {
        // Handle objects with __toString method
        if (method_exists($var, '__toString')) {
            return parseToBool((string)$var, $strict);
        }

        // Handle Countable objects
        if ($var instanceof Countable) {
            return count($var) > 0;
        }

        // Other objects are truthy
        return true;
    }

    // Handle resources
    if (is_resource($var)) {
        return true;
    }

    // Fallback - use PHP's built-in boolean conversion
    return (bool)$var;
}


function format_price($value, $currency = 'EGP', $showZeroAs = '-')
{
    if (!$value) {
        return $showZeroAs;
    }

    $formatted = sprintf('%g', $value);
    return $currency . ' ' . $formatted;
}

function format_price_detailed($value, $currency = 'EGP', $showZeroAs = '-')
{
    if (!$value) {
        return $showZeroAs;
    }

    $formatted = rtrim(rtrim(number_format($value, 2), '0'), '.');
    return $currency . ' ' . $formatted;
}


function format_number($value, int $decimals = 2): ?string
{
    if ($value === null || $value === '') {
        return null;
    }
    $number = (float) $value;

    $formatted = rtrim(rtrim(number_format($number, $decimals, '.', ''), '0'), '.');
    return $formatted;
}





function format_phone(string $phone): string
{
    $phone = trim($phone);
    if ($phone === '') {
        return '';
    }

    if (preg_match('/^(\d+)-(\d+)$/', $phone, $matches)) {
        [, $countryCode, $national] = $matches;
        $groups = [];
        while (strlen($national) > 4) {
            $groups[] = substr($national, 0, 3);
            $national = substr($national, 3);
        }
        if ($national !== '') {
            $groups[] = $national;
        }
        $formattedNational = implode(' ', $groups);
        return '+' . $countryCode . ' ' . $formattedNational;
    }

    if (preg_match('/^\d+$/', $phone)) {
        $national = $phone;
        $groups = [];
        while (strlen($national) > 4) {
            $groups[] = substr($national, 0, 3);
            $national = substr($national, 3);
        }
        if ($national !== '') {
            $groups[] = $national;
        }
        return implode(' ', $groups);
    }

    return preg_replace('/\s+/', ' ', $phone);
}
