<?php

namespace Appetiser\Auth\Http\Controllers\V1\AccountSettings;

use App\Services\HubSpotService;
use Appetiser\Auth\Http\Controllers\Controller;
use Appetiser\Auth\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DeleteAccountController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('verification-token');
    }

    public function __invoke(Request $request, HubSpotService $hubSpotService): JsonResponse
    {
        /** @var User $user */
        $user = auth()->user();

        $user->tokens()->delete();

        $user->delete();

        // Delete HubSpot contact if the user has a HubSpot contact ID
        if (config('services.hubspot.enabled') && $user->hubspot_contact_id) {
            $hubSpotService->deleteContact($user->hubspot_contact_id);
        }

        return response()->json([], Response::HTTP_OK);
    }
}
