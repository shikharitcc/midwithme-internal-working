<?php

namespace App\Listeners;

use App\Events\SetNotificationSettings;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SetNotificationSettingsListener implements ShouldQueue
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
    public function handle(SetNotificationSettings $event): void
    {
        $user = $event->user;

        $user->setNotificationSettings();
    }
}
