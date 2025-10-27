<?php

namespace App\Models;

use App\Actions\User\Mum\MumPregnancy\CalculateCurrentPregnancyWeek;
use App\Actions\User\Mum\MumPregnancy\CalculateDateConceived;
use App\Enums\PregnancyPeriodConstant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MumPregnancy extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'labor_due_date' => 'date',
        'is_home_birth' => 'boolean',
        'dont_know_birth_hospital' => 'boolean',
        'dont_know_home_birth_affiliated_hospital' => 'boolean',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function mum(): BelongsTo
    {
        return $this->belongsTo(Mum::class);
    }

    public function birthHospital(): BelongsTo
    {
        return $this->belongsTo(Hospital::class, 'birth_hospital_id');
    }

    public function homeBirthAffiliatedHospital(): BelongsTo
    {
        return $this->belongsTo(Hospital::class, 'home_birth_affiliated_hospital_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessor methods
    |--------------------------------------------------------------------------
    */

    public function getCurrentPregnancyWeekAttribute(): int
    {
        return (new CalculateCurrentPregnancyWeek)->handle($this->labor_due_date);
    }

    public function getAveragePregnancyWeeksAttribute(): int
    {
        return PregnancyPeriodConstant::AVERAGE_PREGNANCY_PERIOD;
    }

    public function getPregnancyWeekProgressAttribute(): int
    {
        return ($this->current_pregnancy_week / $this->average_pregnancy_weeks) * 100;
    }

    public function getDateConceivedAttribute(): string
    {
        return (new CalculateDateConceived)->handle($this->labor_due_date);
    }

    public function getPrimaryHospitalIdAttribute(): ?int
    {
        return $this->birth_hospital_id ?? $this->home_birth_affiliated_hospital_id;
    }

    public function getPrimaryHospitalAttribute(): ?Hospital
    {
        if ($this->relationLoaded('homeBirthAffiliatedHospital') && $this->is_home_birth) {
            return $this->homeBirthAffiliatedHospital;
        }

        if ($this->relationLoaded('birthHospital')) {
            return $this->birthHospital;
        }

        return null;
    }

    public function isHospitalBirth(): bool
    {
        return filled($this->birth_hospital_id);
    }

    public function isHomeBirth(): bool
    {
        return $this->is_home_birth;
    }
}
