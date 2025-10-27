<?php

namespace App\Http\Controllers\Api\V1\StudentMidwife\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentMidwife\Profile\InterestRequest;
use Appetiser\Auth\Http\Resources\UserResource;
use Appetiser\Auth\Models\User;
use Illuminate\Support\Facades\DB;

class InterestController extends Controller
{
    public function __invoke(InterestRequest $request)
    {
        /** @var User $user */
        $user = $request->user();

        DB::transaction(function () use ($request, $user) {
            $user->setUserInterests($request->validated('interest_ids'));
        });

        return UserResource::make($user->load('userInterests'));
    }
}
