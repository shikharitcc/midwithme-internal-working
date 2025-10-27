<?php

namespace App\Models\Traits\StudentMidwife;

use App\Models\StudentMidwifeHospital;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait HasStudentMidwifeHospitals
{
    public function studentMidwifeHospitals(): HasMany
    {
        return $this->hasMany(StudentMidwifeHospital::class);
    }

    public function setStudentMidwifeHospitals(array $hospitalIds): void
    {
        $this->studentMidwifeHospitals()->delete();

        foreach ($hospitalIds as $hospitalId) {
            $this->studentMidwifeHospitals()->updateOrCreate([
                'hospital_id' => $hospitalId,
            ]);
        }
    }
}
