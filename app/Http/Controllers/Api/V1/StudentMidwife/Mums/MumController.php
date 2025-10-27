<?php

namespace App\Http\Controllers\Api\V1\StudentMidwife\Mums;

use App\Http\Controllers\Controller;
use App\Http\Resources\MumResource;
use App\Models\Mum;
use Illuminate\Http\Request;

class MumController extends Controller
{
    public function show(Request $request, string $id): MumResource
    {
        /** @var User $user */
        $user = $request->user();

        $user = $user->load('userInterests', 'accountable.studentMidwifeHospitals');

        $mum = Mum::query()
            ->with('location')
            ->with('mumPairRequest')
            ->with(['account' => function ($query) use ($user) {
                $query->eagerLoadUserInterestsWithMatched($user->userInterests);
                $query->with('avatar');
            }])
            ->eagerLoadCurrentMumPregnancyWithMatchedHospital($user->accountable->studentMidwifeHospitals)
            ->findOrFail($id);

        return MumResource::make($mum);
    }
}
