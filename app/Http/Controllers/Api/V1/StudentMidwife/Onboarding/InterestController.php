<?php

namespace App\Http\Controllers\Api\V1\StudentMidwife\Onboarding;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentMidwife\Onboarding\InterestRequest;
use App\Models\StudentMidwife;
use Appetiser\Auth\Http\Resources\UserResource;
use Appetiser\Auth\Models\User;
use Illuminate\Support\Facades\DB;

class InterestController extends Controller
{
    public function __invoke(InterestRequest $request)
    {
        /** @var User $user */
        $user = $request->user();

        /** @var StudentMidwife $studentMidwife */
        $studentMidwife = $user->accountable;

        DB::transaction(function () use ($request, $user, $studentMidwife) {
            $user->setUserInterests($request->validated('interest_ids'));

            $studentMidwife->updateOnboardingFlag('has_onboarding_interests');
        });

        return UserResource::make($user->load('userInterests'));
    }
}
