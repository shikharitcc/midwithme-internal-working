<?php

namespace App\Listeners;

use App\Events\MumPairRequestCancelled;
use App\Notifications\Ably\ChannelNotification;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Enums\ChannelEvent;
use Appetiser\Chat\Models\Member;

class BroadcastCancelledPairRequest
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
    public function handle(MumPairRequestCancelled $event): void
    {
        if (config('app.env') === 'testing') {
            return;
        }

        $channel = $event->channel;

        $channel->members->each(function (Member $member) use ($channel) {
            /** @var User $memberUser */
            $memberUser = $member->model;

            $memberUser->notify(new ChannelNotification(
                channel: $channel,
                eventName: ChannelEvent::PAIR_REQUEST_CANCELLED
            ));
        });
    }
}
