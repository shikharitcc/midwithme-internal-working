<?php

namespace App\Models\Traits\Mum;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;

trait EagerLoadMatchedMumHospital
{
    public function scopeEagerLoadCurrentMumPregnancyWithMatchedHospital(Builder $query, Collection $studentMidwifeHospitals): void
    {
        $studentMidwifeHospitalIds = $this->getStudentMidwifeHospitalIds($studentMidwifeHospitals);

        $query->with(['currentMumPregnancy' => function ($query) use ($studentMidwifeHospitalIds) {
            $query->with([
                'birthHospital',
                'homeBirthAffiliatedHospital',
            ]);
            $this->baseQueryMatchedMumHospital($query, $studentMidwifeHospitalIds);
        }]);
    }

    private function baseQueryMatchedMumHospital(BelongsTo $query, array $studentMidwifeHospitalIds): void
    {
        $placeholders = count($studentMidwifeHospitalIds) ? str_repeat('?,', count($studentMidwifeHospitalIds) - 1).'?' : '?';

        $bindings = count($studentMidwifeHospitalIds) ? $studentMidwifeHospitalIds : [0 => null];

        $duplicateBindings = collect()->times(2)->map(fn () => $bindings)->all();

        $mergeBindings = [];
        foreach ($duplicateBindings as $duplicateBinding) {
            $mergeBindings = array_merge($mergeBindings, $duplicateBinding);
        }

        $query->select(
            'mum_pregnancies.*',
            DB::raw("(CASE WHEN mum_pregnancies.birth_hospital_id IN ({$placeholders}) THEN 1 ELSE 0 END) AS is_birth_hospital_matched"),
            DB::raw("(CASE WHEN mum_pregnancies.home_birth_affiliated_hospital_id IN ({$placeholders}) THEN 1 ELSE 0 END) AS is_home_birth_affiliated_hospital_matched")
        )
            ->setBindings($mergeBindings);
    }

    private function getStudentMidwifeHospitalIds(?Collection $studentMidwifeHospitals = null): array
    {
        return $studentMidwifeHospitals ? $studentMidwifeHospitals->pluck('hospital_id')->toArray() : [];
    }
}
