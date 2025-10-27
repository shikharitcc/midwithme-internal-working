<?php

namespace App\Actions\User\Mum\MumPregnancy;

use App\Enums\PregnancyPeriodConstant;
use Illuminate\Support\Carbon;

class CalculateDateConceived
{
    public function handle(?Carbon $laborDueDate): string
    {
        $status = '';

        if ($laborDueDate) {
            $status = $laborDueDate->subWeeks(PregnancyPeriodConstant::AVERAGE_PREGNANCY_PERIOD)->format('Y-m-d');
        }

        return $status;
    }
}
