<?php

namespace Appetiser\Chat\Listeners;

use Appetiser\Chat\Enums\MessageEvent;
use Appetiser\Chat\Events\MessageCreated;
use Appetiser\Chat\Facades\Chat;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\Traits\BroadcastToChannel;
use Illuminate\Support\Arr;

class BroadcastMessageCreated
{
    use BroadcastToChannel;

    public function handle(MessageCreated $event): void
    {
        if (config('app.env') === 'testing') {
            return;
        }

        $message = $event->message;

        $message->load('sender.model.avatar', 'attachments');

        /** @var Channel $channel */
        $channel = $message->channel;

        if ($channel) {
            $message = (array) \Appetiser\Chat\Http\Resources\MessageResource::make($message)
                ->toResponse(request())
                ->getData();

            Chat::broadcast(
                Arr::wrap($channel->getChannelName()),
                MessageEvent::CREATED,
                $message
            );
        }
    }
}
