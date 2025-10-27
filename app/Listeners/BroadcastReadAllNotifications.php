<?php

namespace App\Listeners;

use App\Enums\NotificationEvent;
use App\Events\ReadAllNotification;
use App\Notifications\Ably\UserChannelNotification;
use Appetiser\Auth\Http\Resources\UserResource;
use Appetiser\Notification\Models\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class BroadcastReadAllNotifications implements ShouldQueue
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
    public function handle(ReadAllNotification $event): void
    {
        if (config('app.env') === 'testing') {
            return;
        }

        $user = $event->notifiable;

        $notifications = Notification::whereIn('id', $event->notificationIds)->get();

        $user->updated_notifications = $notifications;

        $user->append('unread_notification_count');

        $subject = UserResource::make($user)
            ->toResponse(request())
            ->getData();

        $subject = (array) data_get($subject, 'data', $subject);

        if (count($event->notificationIds)) {
            $event->notifiable->notify(new UserChannelNotification(
                event: NotificationEvent::UPDATED,
                subject: $subject
            ));
        }
    }
}
