<?php

namespace App\Models\Traits\Mum;

use App\Enums\PregnancyPeriodConstant;
use App\Models\Mum;

trait InteractsWithChecklistWeekly
{
    public function getChecklistWeekly(Mum $mum, int $currentWeek)
    {
        $mum->currentMumPregnancy?->append('currentPregnancyWeek');
        $currentWeek = $currentWeek <= 0 ? $mum->currentMumPregnancy->currentPregnancyWeek : $currentWeek;
        do {
            $checklists = $mum->checklists()->whereHas('week', function ($query) use ($currentWeek) {
                $query->where('week_no', $currentWeek);
            });
            $currentWeek++;
        } while ($checklists->count() <= 0 && $currentWeek <= PregnancyPeriodConstant::AVERAGE_PREGNANCY_PERIOD);

        return $checklists->with(['week.trimester']);
    }
}
