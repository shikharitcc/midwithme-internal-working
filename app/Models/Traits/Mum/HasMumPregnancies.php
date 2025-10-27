<?php

namespace App\Models\Traits\Mum;

use App\Enums\DontKnowYetOption;
use App\Models\MumPregnancy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait HasMumPregnancies
{
    public function mumPregnancies(): HasMany
    {
        return $this->hasMany(MumPregnancy::class);
    }

    public function currentMumPregnancy(): BelongsTo
    {
        return $this->belongsTo(MumPregnancy::class, 'mum_pregnancy_id');
    }

    public function setDueDate(string $dueDate): void
    {
        $mumPregnancy = $this->mumPregnancies()->updateOrCreate([], [
            'labor_due_date' => $dueDate,
        ]);

        $this->update([
            'mum_pregnancy_id' => $mumPregnancy->id,
        ]);
    }

    public function setHospital($selectedBirthHospitalId = null, bool $isHomeBirth = false, $selectedHomeBirthAffiliatedHospitalId = null): void
    {
        $dbParams = [
            'is_home_birth' => $isHomeBirth,
        ];

        $birthHospitalFields = $this->getBirthHospitalFields($isHomeBirth, $selectedBirthHospitalId);
        $homeBirthAffiliatedHospitalFields = $this->getHomeBirthAffiliatedHospitalFields($isHomeBirth, $selectedHomeBirthAffiliatedHospitalId);

        $dbParams = [
            ...$dbParams,
            ...$birthHospitalFields,
            ...$homeBirthAffiliatedHospitalFields,
        ];

        $mumPregnancy = $this->mumPregnancies()->updateOrCreate([], $dbParams);

        $this->update([
            'mum_pregnancy_id' => $mumPregnancy->id,
        ]);
    }

    private function getBirthHospitalFields(bool $isHomeBirth, $selectedBirthHospitalId): array
    {
        $dbFields = [
            'dont_know_birth_hospital' => false,
            'birth_hospital_id' => null,
        ];

        if (! $isHomeBirth) {
            $dbFields['dont_know_birth_hospital'] = false;
            $dbFields['birth_hospital_id'] = $selectedBirthHospitalId;

            if ($selectedBirthHospitalId == DontKnowYetOption::ID) {
                $dbFields['dont_know_birth_hospital'] = true;
                $dbFields['birth_hospital_id'] = null;
            }
        }

        return $dbFields;
    }

    private function getHomeBirthAffiliatedHospitalFields(bool $isHomeBirth, $selectedHomeBirthAffiliatedHospitalId): array
    {
        $dbFields = [
            'dont_know_home_birth_affiliated_hospital' => false,
            'home_birth_affiliated_hospital_id' => null,
        ];

        if ($isHomeBirth) {
            $dbFields['dont_know_home_birth_affiliated_hospital'] = $selectedHomeBirthAffiliatedHospitalId == DontKnowYetOption::ID ? true : false;
            $dbFields['home_birth_affiliated_hospital_id'] = $selectedHomeBirthAffiliatedHospitalId != DontKnowYetOption::ID ? $selectedHomeBirthAffiliatedHospitalId : null;
        }

        return $dbFields;
    }
}
