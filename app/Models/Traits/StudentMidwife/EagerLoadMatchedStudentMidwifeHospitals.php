<?php

namespace App\Models\Traits\StudentMidwife;

use App\Models\MumPregnancy;
use Illuminate\Support\Facades\DB;

trait EagerLoadMatchedStudentMidwifeHospitals
{
    public function scopeEagerLoadStudentMidwifeHospitalsWithMatched($query, ?MumPregnancy $currentMumPregnancy = null): void
    {
        $mumHospitalId = $this->getHospitalId($currentMumPregnancy);

        $query->with(['studentMidwifeHospitals' => function ($query) use ($mumHospitalId) {
            return $this->baseQueryMatchedMidwifeHospitals($query, $mumHospitalId);
        }]);
    }

    private function baseQueryMatchedMidwifeHospitals($query, $mumHospitalId): void
    {
        $bindings = [$mumHospitalId] ?? [];

        $query->select(
            'student_midwife_hospitals.*',
            DB::raw('(CASE WHEN student_midwife_hospitals.hospital_id = ? THEN 1 ELSE 0 END) AS is_hospital_matched')
        )
            ->setBindings($bindings)
            ->with('hospital')
            ->orderBy('is_hospital_matched', 'DESC');
    }

    private function getHospitalId(?MumPregnancy $currentMumPregnancy = null): ?int
    {
        if (! $currentMumPregnancy) {
            return null;
        }

        return $currentMumPregnancy->birth_hospital_id ?? $currentMumPregnancy->home_birth_affiliated_hospital_id;
    }
}
