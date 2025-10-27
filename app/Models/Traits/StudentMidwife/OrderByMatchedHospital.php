<?php

namespace App\Models\Traits\StudentMidwife;

use App\Models\StudentMidwifeHospital;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

trait OrderByMatchedHospital
{
    public function scopeOrderByMatchedHospital(Builder $query, int $hospitalId, string $direction = 'desc')
    {
        $column = StudentMidwifeHospital::select(DB::raw('COUNT(*) as matched_hospital'))
            ->whereColumn('student_midwife_id', 'users.accountable_id')
            ->where('hospital_id', $hospitalId)
            ->groupBy('student_midwife_id');

        $query->addSelect([
            'matched_hospital' => $column,
        ]);

        return $query->orderBy('matched_hospital', $direction);
    }
}
