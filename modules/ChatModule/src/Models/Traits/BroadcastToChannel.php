<?php

namespace Appetiser\Chat\Models\Traits;

use Appetiser\Chat\Facades\Chat;
use Appetiser\Chat\Models\Channel;
use Illuminate\Support\Arr;

trait BroadcastToChannel
{
    public function broadcastToChannel(string $channel, string $event, array $payload): void
    {
        Chat::broadcast(
            Arr::wrap($channel),
            $event,
            $payload
        );
    }

    public function broadcastToChannelMembers(Channel $channel, string $event, $payload): void
    {
        $userQuery = app(Chat::userModelClass())
            ->newQuery()
            ->whereHas('channels', function ($query) use ($channel) {
                $query->whereKey($channel->getKey());
            });

        foreach ($userQuery->cursor() as $user) {
            dispatch(function () use ($user, $event, $payload) {
                if (is_callable($payload)) {
                    $payload = call_user_func($payload, $user);
                }
                if (is_array($payload)) {
                    $this->broadcastToChannel($user->getUserChannelName(), $event, $payload);
                }
            });
        }
    }
}
