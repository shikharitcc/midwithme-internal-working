<?php

namespace App\Http\Controllers\Api\V1\StudentMidwife\Onboarding;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentMidwife\Onboarding\PersonalInformationRequest;
use App\Models\StudentMidwife;
use App\Services\HubSpotService;
use Appetiser\Auth\Http\Resources\UserResource;
use Appetiser\Auth\Models\User;
use Illuminate\Support\Facades\DB;

class PersonalInformationController extends Controller
{
    public function __invoke(PersonalInformationRequest $request, HubSpotService $hubSpotService)
    {
        /** @var User $user */
        $user = $request->user();

        /** @var StudentMidwife $studentMidwife */
        $studentMidwife = $user->accountable;
        $updatedAccount = isset($user->first_name);

        $user = DB::transaction(function () use ($request, $user, $studentMidwife, $hubSpotService, $updatedAccount) {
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

            $studentMidwife->update([
                'university' => $request->validated('university'),
                'has_onboarding_personal_details' => true,
            ]);

            return $user;
        });

        return UserResource::make($user->load('accountable'));
    }
}
