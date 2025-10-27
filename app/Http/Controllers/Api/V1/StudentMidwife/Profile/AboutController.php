<?php

namespace App\Http\Controllers\Api\V1\StudentMidwife\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentMidwife\Profile\AboutRequest;
use App\Models\StudentMidwife;
use Appetiser\Auth\Http\Resources\UserResource;
use Appetiser\Auth\Models\User;
use Illuminate\Support\Facades\DB;

class AboutController extends Controller
{
    public function __invoke(AboutRequest $request)
    {
        /** @var User $user */
        $user = $request->user();

        /** @var StudentMidwife $studentMidwife */
        $studentMidwife = $user->accountable;

        DB::transaction(function () use ($request, $studentMidwife) {
            $studentMidwife->update([
                'about' => $request->validated('about'),
            ]);
        });

        return UserResource::make($user->load('accountable'));
    }
}
