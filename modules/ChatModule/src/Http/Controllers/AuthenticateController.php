<?php

namespace Appetiser\Chat\Http\Controllers;

use Ably\Laravel\Facades\Ably;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Arr;

class AuthenticateController extends Controller
{
    public function __invoke(Request $request): JsonResource|array
    {
        $user = $request->user();

        $result = Ably::getFacadeRoot()->auth->createTokenRequest([
            'ttl' => 43200000,
            'clientId' => $user->getClientIdentifier(),
        ])->toArray();

        if ($request->input('formatted')) {
            return JsonResource::make(Arr::snakeKeys($result));
        }

        return $result;
    }
}
