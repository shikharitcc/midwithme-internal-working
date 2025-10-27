<?php

namespace Appetiser\Chat\Http\Controllers;

use Appetiser\Auth\Models\User;
use Appetiser\Chat\Actions\Channels\EstablishDirectChat;
use Appetiser\Chat\Actions\Channels\EstablishGroupChat;
use Appetiser\Chat\Enums\ChannelType;
use Appetiser\Chat\Enums\ChannelVisibility;
use Appetiser\Chat\Facades\Chat;
use Appetiser\Chat\Http\Resources\ChannelResource;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\ChannelRequest;
use Appetiser\Chat\Models\Traits\BroadcastToChannel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ChannelController extends Controller
{
    use BroadcastToChannel;

    public function index(Request $request): AnonymousResourceCollection
    {
        /** @var Model $user */
        $user = $request->user();

        $collection = QueryBuilder::for(Channel::class)
            ->allowedFilters([
                AllowedFilter::callback('with_none_member_channel', function ($query, $condition) use ($user) {
                    $query->where(function ($query) use ($user, $condition) {
                        $query->whereHasMember($user);
                        if (boolval($condition)) {
                            $query->orWhere(function ($query) {
                                $query->where('type', ChannelType::GROUP);
                                $query->where('visibility', ChannelVisibility::PUBLIC);
                            });
                        }
                    });
                })->default(false),
                AllowedFilter::callback('with_empty_conversation', function ($query, $condition) use ($user) {
                    if (! boolval($condition)) {
                        $query->doesntHaveEmptyConversationFor($user);
                    }
                })->default(false),
            ])
            ->with('admins')
            ->withCount(['members', 'messages'])
            ->withSpecificAttributesForUser($user)
            ->whereNotBlockedFor($user)
            ->excludedUnAcceptedChannelBy($user)
            ->latest('last_activity_at')
            ->paginate($request->perPage());

        return ChannelResource::collection($collection)
            ->additional([
                'meta' => [
                    'chat_request_count' => ChannelRequest::query()
                        ->whereHas('channel', function ($query) use ($user) {
                            $query->whereNotBlockedFor($user)
                                ->doesntHaveEmptyConversationFor($user);
                        })
                        ->WhereIsRecipient($user)
                        ->WhereIsPending()
                        ->count(),
                ],
            ]);
    }

    public function show(Request $request, int $channelId): ChannelResource
    {
        $channel = Channel::query()
            ->withSpecificAttributesForUser($request->user())
            ->findOrFail($channelId);

        return ChannelResource::make($channel);
    }

    public function chatRequest(Request $request): AnonymousResourceCollection
    {
        /** @var Model $user */
        $user = $request->user();

        $collection = Channel::query()
            ->withCount(['members', 'messages'])
            ->withSpecificAttributesForUser($user)
            ->isDirectChannel()
            ->whereHasMember($user)
            ->whereNotBlockedFor($user)
            ->doesntHaveEmptyConversationFor($user)
            ->where(function ($query) use ($user) {
                $query->whereHas('channelRequest', function ($query) use ($user) {
                    $query->WhereIsRecipient($user);
                    $query->whereIsPending();
                });
            })
            ->latest('last_activity_at')
            ->paginate($request->perPage());

        return ChannelResource::collection($collection);
    }

    public function store(
        Request $request,
        EstablishDirectChat $establishDirectChat,
        EstablishGroupChat $establishGroupChat
    ): ChannelResource|JsonResponse {
        $request->validate([
            'type' => [
                'required',
                Rule::in(ChannelType::getValues()),
            ],
            'user_id' => [
                Rule::requiredIf(request()->input('type') === ChannelType::DIRECT),
                'array',
                'exists:'.Chat::userModelClass().',id',
            ],
            'slug' => ['sometimes'],
            'label' => ['nullable'],
        ]);

        /** @var User $currentUser */
        $currentUser = auth()->user();

        Gate::authorize('create', Channel::class);

        if ($request->input('type') === ChannelType::DIRECT) {
            $channel = $establishDirectChat
                ->withInitiator($currentUser)
                ->withMembers($request->input('user_id'))
                ->execute();
        } else {
            $channel = $establishGroupChat
                ->withInitiator($currentUser)
                ->withMembers($request->input('user_id'))
                ->when(! empty($request->input('label')), function ($istablishGroupChat) use ($request) {
                    $istablishGroupChat->withLabel($request->input('label'));
                })
                ->when(! empty($request->input('slug')), function ($istablishGroupChat) use ($request) {
                    $istablishGroupChat->withSlug($request->input('slug'));
                })
                ->execute();
        }

        $channel->load([
            'members' => function ($query) use ($currentUser) {
                $query->with('model.avatar');
                $query->withoutUser($currentUser);
                $query->limit(10);
            },
        ]);

        return ChannelResource::make($channel);
    }

    /**
     * Update the last read of the current user
     */
    public function read(Request $request, Channel $channel): JsonResponse
    {
        $request->user()
            ->updateLastReadAtForChannel($channel);

        return $this->respondWithEmptyData();
    }

    public function mute(Request $request, Channel $channel): JsonResponse
    {
        $request->user()
            ->muteChannel($channel);

        return $this->respondWithEmptyData();
    }

    public function unmute(Request $request, Channel $channel): JsonResponse
    {
        $request->user()
            ->unmuteChannel($channel);

        return $this->respondWithEmptyData();
    }

    public function join(Request $request, Channel $channel): JsonResponse
    {
        abort_if(
            $channel->type === ChannelType::DIRECT || $channel->visibility === ChannelVisibility::PRIVATE,
            403,
            'You are not allowed to join this channel.'
        );

        $channel->addMember($request->user());

        return $this->respondWithEmptyData();
    }

    public function leave(Request $request, Channel $channel): JsonResponse
    {
        abort_if($channel->type === ChannelType::DIRECT, 403, 'Unsupported Functionality.');

        $channel->removeMember($request->user());

        return $this->respondWithEmptyData();
    }

    public function acceptRequest(Request $request, Channel $channel): JsonResponse
    {
        /** @var Model $user */
        $user = $request->user();

        $result = ChannelRequest::query()
            ->where('channel_id', $channel->getKey())
            ->WhereIsRecipient($user)
            ->whereIsPending()
            ->update(['accepted_at' => now()]);

        if ($result) {
            $channel->updateLastActivity();
        }

        return $this->respondWithEmptyData();
    }

    public function declineRequest(Request $request, Channel $channel): JsonResponse
    {
        $user = $request->user();

        $exists = ChannelRequest::query()
            ->where('channel_id', $channel->getKey())
            ->whereIsRecipient($user)
            ->whereIsPending()
            ->exists();

        if ($exists) {
            DB::transaction(function () use ($user, $channel) {
                // If user declines the chat request, we will hide this channel on his/her list.
                $channel->blockFor($user);

                $user->deleteConversationFor($channel);
            });
        }

        return $this->respondWithEmptyData();
    }

    public function getChannelByUser(Request $request, User $counterpartUser): ChannelResource
    {
        /** @var User $user */
        $currentUser = $request->user();

        $channel = Channel::query()
            ->whereHas('members', function ($query) use ($currentUser, $counterpartUser) {
                $query->where('model_type', $currentUser->getMorphClass());
                $query->whereIn('model_id', [$currentUser->getKey(), $counterpartUser->getKey()]);
            })
            ->firstOrFail();

        return ChannelResource::make($channel);
    }
}
