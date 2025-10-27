<?php

namespace App\Listeners;

use App\Events\MumPairRequestDeclined;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SetMessagesToHidden implements ShouldQueue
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
    public function handle(MumPairRequestDeclined $event): void
    {
        $event->mumPairRequest->channel->messages()->update(['hidden_at' => now()]);
    }
}
