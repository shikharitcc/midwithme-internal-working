<?php

namespace App\Http\Controllers\Api\V1\Mums\Chat;

use App\Actions\User\Mum\MumPairRequest\CreatePairRequest;
use App\Http\Controllers\Controller;
use App\Http\Resources\MumPairRequestResource;
use App\Models\MumPairRequest;
use Appetiser\Chat\Models\Channel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PairRequestController extends Controller
{
    public function create(Request $request, Channel $channel)
    {
        Gate::authorize('create', [MumPairRequest::class, $channel]);

        $mumPairRequest = (new CreatePairRequest)->execute($request->user(), $channel);

        return MumPairRequestResource::make($mumPairRequest);
    }

    public function cancel(Request $request, MumPairRequest $mumPairRequest)
    {
        Gate::authorize('cancel', $mumPairRequest);

        $mumPairRequest->cancel($request->user());

        return $this->respondWithEmptyData();
    }

    public function unpair(Request $request, MumPairRequest $mumPairRequest)
    {
        $user = $request->user();

        Gate::authorize('unpairByMum', $mumPairRequest);

        $mumPairRequest->unpair($user);

        return $this->respondWithEmptyData();
    }

    /**
     * Only used on staging - testing purposes.
     */
    public function destroy(MumPairRequest $mumPairRequest)
    {
        if (config('app.env') === 'production') {
            abort(404);
        }

        $mumPairRequest->delete();

        return $this->respondWithEmptyData();
    }

    /**
     * Only used on staging - testing purposes.
     */
    public function resetToPending(MumPairRequest $mumPairRequest)
    {
        if (config('app.env') === 'production') {
            abort(404);
        }

        $mumPairRequest->resetToPending();

        return $this->respondWithEmptyData();
    }
}
