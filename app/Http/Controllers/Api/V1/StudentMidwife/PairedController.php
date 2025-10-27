<?php

namespace App\Http\Controllers\Api\V1\StudentMidwife;

use App\Http\Controllers\Controller;
use App\Http\Resources\MumPairRequestResource;
use App\Models\MumPairRequest;
use Illuminate\Http\Request;

class PairedController extends Controller
{
    public function __invoke(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        $pairs = MumPairRequest::query()
            ->where('student_midwife_id', $user->accountable_id)
            ->whereIsAccepted()
            ->with([
                'channel',
                'mum.account.avatar',
                'mum.currentMumPregnancy.birthHospital',
                'mum.currentMumPregnancy.homeBirthAffiliatedHospital',
            ])
            ->orderByLastActivity()
            ->latest()
            ->get();

        return MumPairRequestResource::collection($pairs);
    }
}
