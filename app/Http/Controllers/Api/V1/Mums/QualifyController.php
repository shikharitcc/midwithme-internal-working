<?php

namespace App\Http\Controllers\Api\V1\Mums;

use App\Enums\DontKnowYetOption;
use App\Http\Controllers\Controller;
use App\Http\Requests\Mums\Onboarding\HospitalLocationRequest;
use App\Models\Hospital;
use App\Models\StudentMidwifeHospital;
use App\Services\Controllers\Api\V1\StudentMidwifeController\FindMatchService;
use Appetiser\PreSigned\Services\CanAttachMedia;

class QualifyController extends Controller
{
    use CanAttachMedia;

    public function __invoke(HospitalLocationRequest $request)
    {
        if ($request->birth_hospital_id !== DontKnowYetOption::ID &&
            $request->home_birth_affiliated_hospital_id !== DontKnowYetOption::ID &&
            ($request->birth_hospital_id || $request->home_birth_affiliated_hospital_id)) {
            $hospital = Hospital::find($request->birth_hospital_id ?? $request->home_birth_affiliated_hospital_id);

            if ($hospital->category && in_array($hospital->category, ['CoCE_NOT_SUPPORTED', 'CoCE_LIMITED_SUPPORT'])) {
                return response()->json(['qualified' => false, 'category' => $hospital->category]);
            }
        }

        // NEW: Placement restriction rule
        $selectedHospitalId = $request->birth_hospital_id ?? $request->home_birth_affiliated_hospital_id;
        if ($selectedHospitalId && $selectedHospitalId !== DontKnowYetOption::ID) {
            $hospital = Hospital::find($selectedHospitalId);

            if ($hospital?->category && strtoupper($hospital->category) === 'PLACEMENT_RESTRICTIONS') {
                $hasAnyStudentMidwife = StudentMidwifeHospital::where('hospital_id', $hospital->id)->exists();

                if (! $hasAnyStudentMidwife) {
                    return response()->json([
                        'qualified' => false,
                        'category' => $hospital->category,
                        'prompt' => 'Oops! There are currently no student midwives assigned in this hospital.',
                        'show_waitlist' => true,
                    ]);
                }

                return response()->json([
                    'qualified' => true,
                    'category' => $hospital->category,
                    'placement_restriction_applied' => true,
                ]);
            }
        }

        $isPrimaryHospital = null;
        $hospitalId = null;

        $isDontKnowPrimary = $request->birth_hospital_id === DontKnowYetOption::ID;
        $isDontKnowAffiliate = $request->home_birth_affiliated_hospital_id === DontKnowYetOption::ID;

        // Handle different scenarios based on hospital selection
        if ($isDontKnowPrimary && $isDontKnowAffiliate) {
            // Signup Card 2: Both hospitals are "I don't know yet" - use home location matching
            $isPrimaryHospital = false;
            $hospitalId = null;
        } elseif ($isDontKnowPrimary && $request->home_birth_affiliated_hospital_id) {
            // Signup Card 2: Primary is "I don't know yet", affiliate is selected - use home location matching
            $isPrimaryHospital = false;
            $hospitalId = null;
        } elseif ($isDontKnowAffiliate && $request->birth_hospital_id) {
            // Signup Card 2: Affiliate is "I don't know yet", primary is selected - use home location matching
            $isPrimaryHospital = false;
            $hospitalId = null;
        } elseif ($isDontKnowPrimary && ! $request->home_birth_affiliated_hospital_id) {
            // Signup Card 2: Only primary is "I don't know yet" - use home location matching
            $isPrimaryHospital = false;
            $hospitalId = null;
        } elseif ($isDontKnowAffiliate && ! $request->birth_hospital_id) {
            // Signup Card 2: Only affiliate is "I don't know yet" - use home location matching
            $isPrimaryHospital = false;
            $hospitalId = null;
        } elseif ($request->birth_hospital_id && $request->birth_hospital_id !== DontKnowYetOption::ID) {
            // Signup Card 1: Primary hospital is selected (including Unknown/Unconfirmed, No Restriction)
            $isPrimaryHospital = true;
            $hospitalId = $request->birth_hospital_id;
        } elseif ($request->home_birth_affiliated_hospital_id &&
            $request->home_birth_affiliated_hospital_id !== DontKnowYetOption::ID
        ) {
            // Signup Card 1: Affiliate hospital is selected (including Unknown/Unconfirmed, No Restriction)
            $isPrimaryHospital = false;
            $hospitalId = $request->home_birth_affiliated_hospital_id;
        }

        $qualified = FindMatchService::init()
            ->findMatch(
                [
                    'latitude' => $request->location['latitude'],
                    'longitude' => $request->location['longitude'],
                    'state' => $request->location['state'],
                ],
                $hospitalId,
                $request->is_home_birth,
                $isPrimaryHospital
            );

        if (! $qualified) {
            return response()->json([
                'qualified' => false,
                'message' => 'It looks like no student midwives are available in your location right now.',
                'subtitle' => "Don't worry! You can join our Waitlist so you will be notified ".
                    'as soon as a match becomes available',
                'show_waitlist' => true,
            ]);
        }

        return response()->json(['qualified' => $qualified]);
    }
}
