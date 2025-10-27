<?php

namespace App\Http\Controllers\Api\V1\StudentMidwife\Chat;

use App\Http\Controllers\Controller;
use App\Models\MumPairRequest;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Http\Resources\ChannelResource;
use Appetiser\Chat\Models\Channel;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ChannelController extends Controller
{
    public function index(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        $collection = QueryBuilder::for(Channel::class)
            ->allowedFilters([
                AllowedFilter::callback('with_empty_conversation', function ($query, $condition) use ($user) {
                    if (! boolval($condition)) {
                        $query->doesntHaveEmptyConversationFor($user);
                    }
                })->default(false),
                AllowedFilter::callback('tab', function ($query, $value) use ($user) {
                    if ($value == 'requests') {
                        $query->where(function (Builder $query) use ($user) {
                            $query->orWhereHas('mumPairRequest', function ($query) use ($user) {
                                $query->where('student_midwife_id', $user->accountable_id);
                                $query->whereIsPending();
                            });
                        });
                    }
                    if ($value == 'paired') {
                        $query->whereHas('mumPairRequest', function (Builder $query) use ($user) {
                            $query->where('student_midwife_id', $user->accountable_id);
                            $query->whereIsAccepted();
                        });
                    }
                }),
            ])
            ->with(['channelRequest', 'mumPairRequest', 'currentChannelStatus'])
            ->withCount(['members', 'messages'])
            ->withSpecificAttributesForUser($user)
            ->whereNotBlockedFor($user)
            ->latest('last_activity_at')
            ->paginate($request->perPage());

        return ChannelResource::collection($collection)
            ->additional([
                'meta' => [
                    'pending_mum_pair_requests_count' => MumPairRequest::query()
                        ->where('student_midwife_id', $user->accountable_id)
                        ->whereIsPending()
                        ->count(),
                    'accepted_mum_pair_requests_count' => MumPairRequest::query()
                        ->where('student_midwife_id', $user->accountable_id)
                        ->whereIsAccepted()
                        ->count(),
                ],
            ]);
    }

    public function show(Request $request, string $channelId): ChannelResource
    {
        /** @var User $user */
        $user = $request->user();

        $user = $user->load('userInterests', 'accountable.studentMidwifeHospitals');

        $channel = Channel::query()
            ->with([
                'members' => function (Builder|HasMany $query) use ($user) {
                    $query->with([
                        'model' => function ($query) use ($user) {
                            $query->with('avatar');
                            $query->with(['accountable' => function ($query) use ($user) {
                                $query->eagerLoadCurrentMumPregnancyWithMatchedHospital($user->accountable->studentMidwifeHospitals);
                                $query->with('location');
                                // $query->with('mumPairRequest');
                                $query->with('mumPairRequests');
                                $query->with('acceptedMumPairRequest');
                            }]);
                            $query->eagerLoadUserInterestsWithMatched($user->userInterests);
                        },
                    ]);
                    $query->withoutUser($user);
                    $query->limit(1);
                },
            ])
            ->with(['channelRequest', 'mumPairRequest', 'currentChannelStatus'])
            ->filterChannelStatus($user)
            ->findOrFail($channelId);

        return ChannelResource::make($channel);
    }
}
