<?php

namespace App\Listeners;

use App\Events\PairRequestUpdated;
use App\Http\Resources\MumPairRequestResource;
use App\Notifications\Ably\UserChannelNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class BroadcastPairRequestUpdated implements ShouldQueue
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
    public function handle(PairRequestUpdated $event): void
    {
        if (config('app.env') === 'testing') {
            return;
        }

        $subject = MumPairRequestResource::make($event->mumPairRequest)
            ->toResponse(request())
            ->getData();

        $subject = (array) data_get($subject, 'data', $subject);

        $event->notifiable->notify(new UserChannelNotification(
            event: $event->event,
            subject: $subject
        ));
    }
}
