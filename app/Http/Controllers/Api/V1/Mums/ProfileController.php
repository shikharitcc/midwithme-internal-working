<?php

namespace App\Http\Controllers\Api\V1\Mums;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mums\Onboarding\AboutRequest;
use App\Http\Requests\Mums\Onboarding\GettingStartedRequest;
use App\Http\Requests\Mums\Onboarding\HospitalLocationRequest;
use App\Http\Requests\Mums\Onboarding\InterestsRequest;
use App\Models\Mum;
use App\Services\HubSpotService;
use Appetiser\Auth\Http\Resources\UserResource;
use Appetiser\Auth\Models\User;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function gettingStarted(GettingStartedRequest $request, HubSpotService    $hubSpotService)
    {
        /** @var User $user */
        $user = auth()->user();

        /** @var Mum $mum */
        $mum = $user->accountable;
        $updatedAccount = isset($user->first_name);

        $user = DB::transaction(function () use ($request, $user, $mum, $hubSpotService, $updatedAccount) {
            if (config('services.hubspot.enabled') && $user->hubspot_contact_id) {
                $hubSpotService->updateContact([
                    'firstname' => $request->validated('first_name'),
                    'lastname' => $request->validated('last_name'),
                    'preferred_name' => $request->validated('preferred_name'),
                    'profile_started_date' => $updatedAccount ? null : now(),
                ], $user->hubspot_contact_id);
            }

            $user->update([
                'first_name' => $request->validated('first_name'),
                'last_name' => $request->validated('last_name'),
                'preferred_name' => $request->validated('preferred_name'),
            ]);

            $mum->setDueDate($request->validated('due_date'));

            return $user;
        });

        return UserResource::make($user->load('accountable.currentMumPregnancy'));
    }

    public function about(AboutRequest $request)
    {
        /** @var User $user */
        $user = auth()->user();

        DB::transaction(function () use ($request, $user) {
            $user->accountable()->update([
                'about' => $request->validated('about'),
            ]);
        });

        return UserResource::make($user->load('accountable'));
    }

    public function hospitalLocation(HospitalLocationRequest $request)
    {
        /** @var User $user */
        $user = auth()->user();

        /** @var Mum $mum */
        $mum = $user->accountable;

        DB::transaction(function () use ($request, $mum) {
            $isHomeBirth = $request->validated('is_home_birth', false);
            $birthHospitalId = $request->validated('birth_hospital_id');
            $homeBirthAffiliatedHospitalId = $request->validated('home_birth_affiliated_hospital_id');

            $mum->setHospital($birthHospitalId, $isHomeBirth, $homeBirthAffiliatedHospitalId);

            $mum->setLocation(
                $request->safe()->location['latitude'],
                $request->safe()->location['longitude'],
                $request->safe()->location
            );
        });

        return UserResource::make($user->load('accountable.currentMumPregnancy', 'accountable.location'));
    }

    public function interests(InterestsRequest $request)
    {
        /** @var User $user */
        $user = auth()->user();

        DB::transaction(function () use ($request, $user) {
            $user->setUserInterests($request->validated('interest_ids'));
        });

        return UserResource::make($user->load('userInterests'));
    }
}
