<?php

namespace App\Http\Controllers\Api\V1\Mums;

use App\Enums\DontKnowYetOption;
use App\Http\Controllers\Controller;
use App\Http\Requests\Mums\StudentMidwife\IndexRequest;
use App\Http\Resources\V2\UserResource;
use App\Models\Hospital;
use App\Models\Mum;
use App\Services\Controllers\Api\V1\StudentMidwifeController\FindMatchService;
use App\Services\Controllers\Api\V1\StudentMidwifeController\IndexService;
use Appetiser\Auth\Enums\ErrorCodes;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Http\Resources\ChannelResource;
use Appetiser\Chat\Models\Channel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class StudentMidwifeController extends Controller
{
    public function index(IndexRequest $request): AnonymousResourceCollection|JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $isPlacementRestriction = false;
        $selectedHospitalId = null;

        /** @var Mum $mum */
        if ($mum = $user->accountable) {
            $mumPregnancy = $mum->mumPregnancies()->first();

            $selectedHospitalId = $mumPregnancy->birth_hospital_id ?: $mumPregnancy->home_birth_affiliated_hospital_id;

            if ($selectedHospitalId && $selectedHospitalId !== DontKnowYetOption::ID) {
                $hospital = Hospital::find($selectedHospitalId);

                if ($hospital && in_array($hospital->category, ['CoCE_NOT_SUPPORTED', 'CoCE_LIMITED_SUPPORT'])) {
                    return response()->json([
                        'qualified' => false,
                        'category' => $hospital->category,
                    ]);
                }

                if ($hospital && strtoupper($hospital->category) === 'PLACEMENT_RESTRICTIONS') {
                    $isPlacementRestriction = true;
                }
            }

            if (! $isPlacementRestriction) {
                $qualified = FindMatchService::init()
                    ->findMatch(
                        [
                            'latitude' => $mum->location['latitude'],
                            'longitude' => $mum->location['longitude'],
                            'state' => $mum->location['state'],
                        ],
                        $mumPregnancy->birth_hospital_id === DontKnowYetOption::ID ||
                            $mumPregnancy->home_birth_affiliated_hospital_id === DontKnowYetOption::ID ? null : $mumPregnancy->birth_hospital_id ?? $mumPregnancy->home_birth_affiliated_hospital_id,
                        $mumPregnancy->is_home_birth,
                    );

                if (! $qualified) {
                    return response()->json(['qualified' => false]);
                }
            }
        }

        // Placement Restriction path - only when hospital is PLACEMENT_RESTRICTIONS
        if ($isPlacementRestriction && $selectedHospitalId) {
            $studentMidwifeUsers = IndexService::init()
                ->getPaginationForPlacementRestriction(
                    user: $user,
                    hospitalId: (int) $selectedHospitalId,
                    perPage: $request->input('per_page', 4)
                );

            $collection = UserResource::collection($studentMidwifeUsers);

            if ($studentMidwifeUsers->total() === 0) {
                $collection->additional([
                    'meta' => [
                        'empty_state_message' => 'No matches at the moment - but good things take time.',
                    ],
                ]);
            }

            return $collection;
        }

        $studentMidwifeUsers = IndexService::init()
            ->getPagination(
                user: $user,
                perPage: $request->input('per_page', 4)
            );

        return UserResource::collection($studentMidwifeUsers);
    }

    public function show(Request $request, User $studentMidwifeUser): UserResource|JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        $user = $user->load('userInterests', 'accountable.currentMumPregnancy');

        if (! $studentMidwifeUser->isStudentMidwife()) {
            return $this->respondWithError(
                ErrorCodes::UNAUTHORIZED_ACTION,
                Response::HTTP_UNAUTHORIZED,
                'User is not student midwife.'
            );
        }

        $channel = Channel::query()
            ->hasMembers([$user, $studentMidwifeUser])
            ->doesntHaveEmptyConversationFor($user)
            ->with('mumPairRequest', 'currentChannelStatus')
            ->first();

        $studentMidwifeUser = $studentMidwifeUser->load([
            'avatar',
            'accountable' => function ($query) use ($user) {
                $query->with('location');
                $query->eagerLoadStudentMidwifeHospitalsWithMatched($user->accountable->currentMumPregnancy);
            },
        ])
            ->loadUserInterestsWithMatched($user->userInterests);

        return UserResource::make($studentMidwifeUser)->additional([
            'meta' => [
                'has_chat_exists' => $channel ? true : false,
                'channel' => $channel ? ChannelResource::make($channel) : null,
            ],
        ]);
    }
}
