<?php

namespace App\Http\Controllers\Api\V1\Mums;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mums\Onboarding\AboutRequest;
use App\Http\Requests\Mums\Onboarding\GettingStartedRequest;
use App\Http\Requests\Mums\Onboarding\HospitalLocationRequest;
use App\Http\Requests\Mums\Onboarding\InterestsRequest;
use App\Http\Requests\Mums\WaitlistRequest;
use App\Models\Mum;
use App\Services\HubSpotService;
use Appetiser\Auth\Http\Resources\UserResource;
use Appetiser\Auth\Models\User;
use Illuminate\Support\Facades\DB;

class WaitlistController extends Controller
{
    public function __invoke(WaitlistRequest $request, HubSpotService $hubSpotService)
    {
        if ($hubSpotService->getContactByEmail($request->email)) {
            return response()->json([
                'message' => 'You are already on the waitlist',
            ], 422);
        }

        $hubSpotService->createContact([
            'email'=> $request->email,
            'firstname'=> $request->first_name,
            'lastname'=> $request->last_name,
        ], true); // for Waitlist, noSMW is true

        return response()->json([
            'message' => 'You have been added to the waitlist',
        ], 200);
    }
}
