<?php

namespace App\Listeners;

use App\Events\PairRequestSent;
use App\Notifications\Ably\PairRequestNotification;
use Appetiser\Chat\Enums\ChannelEvent;

class BroadcastRequestToPairToStudentMidwife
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

        /** @var User $studentMidwifeUser */
        $studentMidwifeUser = $mumPairRequest->studentMidwife->account;

        $studentMidwifeUser->notify(new PairRequestNotification(
            mumPairRequest: $mumPairRequest,
            eventName: ChannelEvent::PAIR_REQUEST_CREATED
        ));
    }
}
