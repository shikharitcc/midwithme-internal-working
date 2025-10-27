<?php

namespace App\Models;

use App\Models\Traits\CanBeOnboarded;
use App\Models\Traits\HasAccount;
use App\Models\Traits\StudentMidwife\EagerLoadMatchedStudentMidwifeHospitals;
use App\Models\Traits\StudentMidwife\HasMumPairRequests;
use App\Models\Traits\StudentMidwife\HasStudentMidwifeHospitals;
use Appetiser\Location\Models\Traits\HasLocation;
use Appetiser\Reporting\Models\Traits\CanBeReported;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Appetiser\Auth\Models\User;

/**
 * @property User $account
 */
class StudentMidwife extends Model
{
    use CanBeReported;
    use EagerLoadMatchedStudentMidwifeHospitals;
    use HasAccount;
    use HasFactory;
    use HasLocation;
    use HasMumPairRequests;
    use HasStudentMidwifeHospitals;
    use CanBeOnboarded;

    protected $guarded = [];

    protected $casts = [
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'has_onboarding_avatar' => 'boolean',
        'has_onboarding_personal_details' => 'boolean',
        'has_onboarding_hospital_and_location' => 'boolean',
        'has_onboarding_about' => 'boolean',
        'has_onboarding_interests' => 'boolean',
        'has_onboarding_subscription' => 'boolean',
        'has_hospital_restriction' => 'boolean',
        'is_tutorial_navigation_done' => 'boolean',
    ];
}
