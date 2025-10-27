<?php

namespace Appetiser\Chat\Http\Controllers;

use Appetiser\Chat\Enums\ChannelType;
use Appetiser\Chat\Facades\Chat;
use Appetiser\Chat\Http\Resources\MemberResource;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\Member;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;
use Spatie\QueryBuilder\QueryBuilder;

class MemberController extends Controller
{
    public function index(Request $request, Channel $channel): AnonymousResourceCollection
    {
        $collection = QueryBuilder::for(Member::class)
            ->with('model', 'roleSetBy')
            ->where('channel_id', $channel->getKey())
            ->paginate($request->perPage());

        return MemberResource::collection($collection);
    }

    public function add(Request $request, Channel $channel): JsonResponse
    {
        abort_if(
            $channel->type === ChannelType::DIRECT,
            403,
            'You are not allowed to add members to a direct channel.'
        );

        $request->validate([
            'user_id' => [
                'required',
                'exists:'.Chat::userModelClass().',id',
                Rule::unique('chat_members', 'model_id')
                    ->where('model_type', app(Chat::userModelClass())->getMorphClass())
                    ->where('channel_id', $channel->getKey()),
            ],
        ]);

        $channel->addMembers(
            app(Chat::userModelClass())->newQuery()->whereIn('id', $request->input('user_id', []))->get()
        );

        return $this->respondWithEmptyData();
    }

    public function remove(Request $request, Channel $channel): JsonResponse
    {
        abort_if(
            $channel->type === ChannelType::DIRECT,
            403,
            'You are not allowed to remove members to a direct channel.'
        );

        $request->validate([
            'user_id' => [
                'required',
                'exists:'.Chat::userModelClass().',id',
                Rule::exists('chat_members', 'model_id')
                    ->where('model_type', app(Chat::userModelClass())->getMorphClass())
                    ->where('channel_id', $channel->getKey()),
            ],
        ]);

        $user = app(Chat::userModelClass())->newQuery()
            ->findOrFail($request->input('user_id'));

        $channel->removeMember($user);

        return $this->respondWithEmptyData();
    }

    /**
     * Add existing member to admins.
     */
    public function addAdmin(Request $request, Channel $channel): JsonResponse
    {
        abort_if($channel->type === ChannelType::DIRECT, 403, 'Admin feature is only supported on group channel.');

        abort_unless($channel->isMemberAnAdmin($request->user()), 403, 'You are not allowed to set admin.');

        $request->validate([
            'user_id' => [
                'required',
                'exists:'.Chat::userModelClass().',id',
                Rule::exists('chat_members', 'model_id')
                    ->where('model_type', app(Chat::userModelClass())->getMorphClass())
                    ->where('channel_id', $channel->getKey()),
            ],
        ]);

        $channel->setAsAdmin(app(Chat::userModelClass())->newQuery()->findOrFail($request->input('user_id')));

        return $this->respondWithEmptyData();
    }

    /**
     * Remove a member from admins.
     */
    public function removeAdmin(Request $request, Channel $channel): JsonResponse
    {
        abort_if($channel->type === ChannelType::DIRECT, 403, 'Admin feature is only supported on group channel.');

        abort_unless($channel->isMemberAnAdmin($request->user()), 403, 'You are not allowed to set admin.');

        $request->validate([
            'user_id' => [
                'required',
                'exists:'.Chat::userModelClass().',id',
                Rule::exists('chat_members', 'model_id')
                    ->where('model_type', app(Chat::userModelClass())->getMorphClass())
                    ->where('channel_id', $channel->getKey()),
            ],
        ]);

        $channel->removeAdmin(app(Chat::userModelClass())->newQuery()->findOrFail($request->input('user_id')));

        return $this->respondWithEmptyData();
    }
}
