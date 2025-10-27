<?php

namespace App\Support;

use DateTimeZone;

class Timezone
{
    /**
     * Check if the given timezone id is valid
     *
     * @param  string  $var
     */
    public static function isValid($timezone): bool
    {
        if (! $timezone) {
            return false;
        }

        return in_array($timezone, static::timezones());
    }

    /**
     * Get an array of valid timezone identifiers.
     */
    public static function timezones(): array
    {
        return collect(DateTimeZone::listAbbreviations())->collapse()->map(function ($tz) {
            return $tz['timezone_id'];
        })->unique()->filter()->toArray();
    }
}
