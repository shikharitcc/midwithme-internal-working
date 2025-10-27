<?php

namespace App\Http\Controllers\Api\V1\StudentMidwife\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentMidwife\Profile\PersonalInformationRequest;
use App\Models\StudentMidwife;
use Appetiser\Auth\Http\Resources\UserResource;
use Appetiser\Auth\Models\User;
use Illuminate\Support\Facades\DB;

class PersonalInformationController extends Controller
{
    public function __invoke(PersonalInformationRequest $request)
    {
        /** @var User $user */
        $user = $request->user();

        /** @var StudentMidwife $studentMidwife */
        $studentMidwife = $user->accountable;

        $user = DB::transaction(function () use ($request, $user, $studentMidwife) {
            $user->update([
                'first_name' => $request->validated('first_name'),
                'last_name' => $request->validated('last_name'),
                'preferred_name' => $request->validated('preferred_name'),
            ]);

            $studentMidwife->update([
                'university' => $request->validated('university'),
            ]);

            return $user;
        });

        return UserResource::make($user->load('accountable'));
    }
}
