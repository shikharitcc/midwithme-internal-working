<?php

namespace App\Listeners;

use App\Events\FirstMessageSent;
use App\Notifications\Ably\ChannelNotification;
use Appetiser\Chat\Enums\ChannelEvent;
use Appetiser\Chat\Models\Channel;
use Illuminate\Support\Collection;
use Appetiser\Chat\Models\Member;
use Appetiser\Chat\Models\Message;
use Illuminate\Contracts\Queue\ShouldQueue;

class BroadcastMessageRequest implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(FirstMessageSent $event): void
    {
        if (config('app.env') === 'testing') {
            return;
        }

        /** @var Message $message */
        $message = $event->message;

        /** @var Channel $channel */
        $channel = $message->channel;

        /** @var Collection<Member> @members */
        $members = $channel->members;

        $members->each(function ($member) use ($channel) {
            /** @var User $memberUser */
            $memberUser = $member->model;

            $memberUser->notify(new ChannelNotification(
                channel: $channel,
                eventName: ChannelEvent::MESSAGE_REQUESTED
            ));
        });
    }
}
