<?php

namespace Appetiser\Auth\Models\Traits;

use App\Events\NotificationCreated;
use Appetiser\Auth\Models\User;

trait SendNotification
{
    public function sendNotification(mixed $notificationInstance, mixed $notificationClass): void
    {
        /** @var User $user */
        $user = $this;

        $user->notify($notificationInstance);

        event(new NotificationCreated($this, $notificationClass));
    }
}
