<?php

namespace App\Http\Controllers\Api\V1\StudentMidwife;

use App\Http\Controllers\Controller;
use Appetiser\Auth\Models\User;
use App\Models\StudentMidwife;
use Appetiser\Auth\Http\Resources\UserResource;
use Illuminate\Http\Request;

class StudentMidwifeTutorialNavigationController extends Controller
{
    public function __invoke(Request $request): UserResource
    {
        $request->validate([
            'is_tutorial_navigation_done' => 'required|boolean',
        ]);

        /** @var User $user */
        $user = $request->user();

        /** @var StudentMidwife $studentMidwife */
        $studentMidwife = $user->accountable;

        $studentMidwife->setTutorialNavigation(
            isDone: $request->input('is_tutorial_navigation_done')
        );

        return UserResource::make($user);
    }
}
