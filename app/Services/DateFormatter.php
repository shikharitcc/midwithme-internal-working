<?php

namespace App\Services;

use Carbon\Carbon;

class DateFormatter
{
    public function format(Carbon $date): string
    {
        $defaultTimezone = config('app.default_timezone_for_frontend');

        $now = now()->setTimezone($defaultTimezone);

        if ($date->isToday()) {
            $date = $date->diffForHumans();
        } elseif ($date->isYesterday()) {
            $date = 'Yesterday';
        } elseif ($date->isSameUnit('week', $now)) {
            $date = $date->format('l');
        } elseif (! $date->isSameUnit('year', $now)) {
            $date = $date->format('d/m/y');
        } else {
            $date = $date->format('M d');
        }

        return $date;
    }
}
