<?php

namespace App\Listeners;

use App\Enums\NotificationEvent;
use App\Events\NotificationCreated;
use App\Notifications\Ably\UserChannelNotification;
use Appetiser\Notification\Http\Resources\NotificationResource;
use Appetiser\Notification\Models\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class BroadcastNotificationToChannel implements ShouldQueue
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
    public function handle(NotificationCreated $event): void
    {
        if (config('app.env') === 'testing') {
            return;
        }

        $notification = Notification::query()
            ->with('notifiable.unreadNotifications', 'actor.avatar')
            ->where('notifiable_type', $event->notifiable->getMorphClass())
            ->where('notifiable_id', $event->notifiable->id)
            ->where('type', $event->notificationClass)
            ->latest()
            ->first();

        $notification->notifiable->append('unread_notification_count');

        $subject = NotificationResource::make($notification)
            ->toResponse(request())
            ->getData();

        $subject = (array) data_get($subject, 'data', $subject);

        $event->notifiable->notify(new UserChannelNotification(
            event: NotificationEvent::CREATED,
            subject: $subject
        ));
    }
}
