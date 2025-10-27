<?php

namespace App\Http\Controllers\Api\V1\StudentMidwife\Chat;

use App\Http\Controllers\Controller;
use App\Http\Resources\MumPairRequestResource;
use App\Models\MumPairRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PairRequestController extends Controller
{
    public function accept(Request $request, MumPairRequest $mumPairRequest)
    {
        $user = $request->user();

        Gate::authorize('accept', $mumPairRequest);

        $mumPairRequest->accept($user);

        return MumPairRequestResource::make($mumPairRequest);
    }

    public function decline(Request $request, MumPairRequest $mumPairRequest)
    {
        $user = $request->user();

        Gate::authorize('decline', $mumPairRequest);

        $mumPairRequest->decline($user);

        return $this->respondWithEmptyData();
    }

    public function unpair(Request $request, MumPairRequest $mumPairRequest)
    {
        $user = $request->user();

        Gate::authorize('unpairByStudentMidwife', $mumPairRequest);

        $mumPairRequest->unpair($user);

        return $this->respondWithEmptyData();
    }
}
