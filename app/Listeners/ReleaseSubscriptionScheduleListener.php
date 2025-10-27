<?php

namespace App\Listeners;

use App\Events\ReleaseSubscriptionSchedule;
use Illuminate\Contracts\Queue\ShouldQueue;

class ReleaseSubscriptionScheduleListener implements ShouldQueue
{
    public $tries = 5;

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
    public function handle(ReleaseSubscriptionSchedule $event): void
    {
        $event->user->releaseSubscriptionSchedule();
    }
}
