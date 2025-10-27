<?php

namespace App\Http\Controllers\Api\V1\StudentMidwife\Onboarding;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentMidwife\Onboarding\HospitalsAndLocationRequest;
use App\Models\StudentMidwife;
use Appetiser\Auth\Http\Resources\UserResource;
use Illuminate\Support\Facades\DB;

class HospitalsAndLocationController extends Controller
{
    public function __invoke(HospitalsAndLocationRequest $request)
    {
        $user = $request->user();

        /** @var StudentMidwife $studentMidwife */
        $studentMidwife = $user->accountable;

        DB::transaction(function () use ($request, $studentMidwife) {
            $hospitalIds = $request->validated('has_hospital_restriction') ? ($request->validated('hospital_ids') ? $request->validated('hospital_ids') : []) : [];

            $studentMidwife->setStudentMidwifeHospitals($hospitalIds);

            $studentMidwife->update([
                'has_hospital_restriction' => $request->validated('has_hospital_restriction'),
                'can_travel_up_to_radius' => ! $request->validated('has_hospital_restriction') ? $request->validated('can_travel_up_to_radius') : null,
            ]);

            $studentMidwife->setLocation(
                $request->validated('location.latitude'),
                $request->validated('location.longitude'),
                $request->validated('location')
            );

            $studentMidwife->updateOnboardingFlag('has_onboarding_hospital_and_location');
        });

        return UserResource::make($user->load('accountable.location', 'accountable.studentMidwifeHospitals'));
    }
}
