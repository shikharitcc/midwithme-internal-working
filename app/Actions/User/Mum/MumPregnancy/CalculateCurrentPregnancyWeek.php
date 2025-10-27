<?php

namespace App\Actions\User\Mum\MumPregnancy;

use App\Enums\PregnancyPeriodConstant;
use Illuminate\Support\Carbon;

class CalculateCurrentPregnancyWeek
{
    public function handle(?Carbon $laborDueDate): int
    {
        $currentPregnancyWeek = 0;

        if ($laborDueDate) {
            $dateConceived = $laborDueDate->copy()->subWeeks(PregnancyPeriodConstant::AVERAGE_PREGNANCY_PERIOD);
            
            if ($dateConceived < now()) {
                //to cover diff in days with float (like 39.13 should already be in 40)
                //->diffInWeeks() only handles the whole number
                $currentPregnancyWeek = ceil($dateConceived->diffInDays(Carbon::now()) / 7);
            }
        }

        return $currentPregnancyWeek;
    }
}
