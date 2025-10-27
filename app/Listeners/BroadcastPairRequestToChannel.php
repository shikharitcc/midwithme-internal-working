<?php

namespace App\Listeners;

use App\Events\PairRequestSent;
use App\Notifications\Ably\PairRequestNotification;
use Appetiser\Chat\Facades\Chat;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;

class BroadcastPairRequestToChannel implements ShouldQueue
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
    public function handle(PairRequestSent $event): void
    {
        if (config('app.env') === 'testing') {
            return;
        }

        $mumPairRequest = $event->mumPairRequest;

        $members = app(Chat::userModelClass())
            ->newQuery()
            ->whereHas('channels', function ($query) use ($mumPairRequest) {
                $query->whereKey($mumPairRequest->channel_id);
            })
            ->get();

        Notification::send($members, new PairRequestNotification($mumPairRequest));
    }
}
