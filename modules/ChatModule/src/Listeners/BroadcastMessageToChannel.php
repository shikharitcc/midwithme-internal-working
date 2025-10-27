<?php

namespace Appetiser\Chat\Listeners;

use Appetiser\Chat\Events\MessageCreated;
use Appetiser\Chat\Facades\Chat;
use Appetiser\Chat\Models\Traits\BroadcastToChannel;
use Appetiser\Chat\Notifications\NewMessage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class BroadcastMessageToChannel implements ShouldQueue
{
    use BroadcastToChannel;

    public function handle(MessageCreated $event): void
    {
        if (config('app.env') === 'testing') {
            return;
        }

        $message = $event->message;

        // Let's assume members are less than a thousand per channel only.
        $members = app(Chat::userModelClass())
            ->newQuery()
            ->whereHas('channels', function ($query) use ($message) {
                $query->whereKey($message->channel_id);
            })
            ->get();

        Notification::send($members, new NewMessage($message));
    }
}
