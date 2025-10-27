<?php

namespace App\Http\Controllers\Api\V1\Mums;

use App\Http\Controllers\Controller;
use Appetiser\Auth\Models\User;
use App\Models\Mum;
use Appetiser\Auth\Http\Resources\UserResource;
use Illuminate\Http\Request;

class MumTutorialNavigationController extends Controller
{
    public function __invoke(Request $request): UserResource
    {
        $request->validate([
            'is_tutorial_navigation_done' => 'required|boolean',
        ]);

        /** @var User $user */
        $user = $request->user();

        /** @var Mum $mum */
        $mum = $user->accountable;

        $mum->setTutorialNavigation(
            isDone: $request->input('is_tutorial_navigation_done')
        );

        return UserResource::make($user);
    }
}
