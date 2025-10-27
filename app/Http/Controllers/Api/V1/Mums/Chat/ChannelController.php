<?php

namespace App\Http\Controllers\Api\V1\Mums\Chat;

use App\Http\Controllers\Controller;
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
            ])
            ->with(['channelRequest', 'mumPairRequest', 'currentChannelStatus'])
            ->withCount(['members', 'messages'])
            ->withSpecificAttributesForUser($user)
            ->whereNotBlockedFor($user)
            ->excludedUnAcceptedChannelBy($user)
            ->latest('last_activity_at')
            ->paginate($request->perPage());

        return ChannelResource::collection($collection);
    }

    public function recent()
    {
        /** @var User $user */
        $user = auth()->user();

        $collection = Channel::with(['lastMessage', 'mumPairRequest'])
            ->withSpecificAttributesForUser($user)
            ->whereNotBlockedFor($user)
            ->excludedUnAcceptedChannelBy($user)
            ->latest('last_activity_at')
            ->take(4)
            ->get();

        $collection->each->append('chat_status');

        return ChannelResource::collection($collection);
    }

    public function show(Request $request, string $channelId): ChannelResource
    {
        /** @var User $user */
        $user = $request->user();

        $user = $user->load('userInterests', 'accountable.currentMumPregnancy');

        $channel = Channel::query()
            ->with([
                'members' => function (Builder|HasMany $query) use ($user) {
                    $query->with([
                        'model' => function ($query) use ($user) {
                            $query->with('avatar');
                            $query->with(['accountable' => function ($query) use ($user) {
                                $query->eagerLoadStudentMidwifeHospitalsWithMatched($user->accountable->currentMumPregnancy);
                                $query->with('location');
                            }]);
                            $query->eagerLoadUserInterestsWithMatched($user->userInterests);
                        },
                    ]);
                    $query->withoutUser($user);
                    $query->limit(25);
                },
            ])
            ->filterChannelStatus($user)
            ->with(['channelRequest', 'mumPairRequest', 'currentChannelStatus'])
            ->findOrFail($channelId);

        return ChannelResource::make($channel);
    }

    /**
     * Only used on staging - testing purposes.
     */
    public function destroy(string $channelId)
    {
        if (config('app.env') === 'production') {
            abort(404);
        }

        $channel = Channel::findOrFail($channelId);

        $channel->delete();

        return $this->respondWithEmptyData();
    }
}
