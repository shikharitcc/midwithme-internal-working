<?php

namespace App\Listeners;

use App\Enums\NotificationEvent;
use App\Events\NotificationHidden;
use App\Notifications\Ably\UserChannelNotification;
use Appetiser\Notification\Http\Resources\NotificationResource;
use Illuminate\Contracts\Queue\ShouldQueue;
use Appetiser\Notification\Models\Notification;
use Illuminate\Queue\InteractsWithQueue;

class BroadcastHiddenNotificationToUserChannel implements ShouldQueue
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
    public function handle(NotificationHidden $event): void
    {
        if (config('app.env') === 'testing') {
            return;
        }

        /** @var Notification $notification */
        $notification = $event->notification;

        $notification->notifiable->append('unread_notification_count');

        $notificationSubject = NotificationResource::make($notification)
            ->toResponse(request())
            ->getData();
            
        $notificationSubject = (array) data_get($notificationSubject, 'data', $notificationSubject);
            
        $notification->notifiable->notify(new UserChannelNotification(
            event: NotificationEvent::HIDDEN,
            subject: $notificationSubject
        ));
    }
}
