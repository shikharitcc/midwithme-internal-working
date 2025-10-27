<?php

namespace App\Listeners;

use App\Events\LogActivity;
use Illuminate\Contracts\Queue\ShouldQueue;

class LogActivityListener implements ShouldQueue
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
    public function handle(LogActivity $event): void
    {
        $user = $event->user;

        $path = $event->path;
        $method = $event->method;

        $user->activityLogs()->create([
            'path' => $path,
            'method' => $method,
        ]);
    }
}
