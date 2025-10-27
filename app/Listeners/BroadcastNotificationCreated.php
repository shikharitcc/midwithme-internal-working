<?php

namespace App\Listeners;

use App\Enums\NotificationEvent;
use App\Events\NotificationCreated;
use App\Models\UserChannel;
use Appetiser\Chat\Facades\Chat;
use Appetiser\Notification\Http\Resources\NotificationResource;
use Appetiser\Notification\Models\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Arr;

class BroadcastNotificationCreated implements ShouldQueue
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

        /** @var UserChannel $userChannel */
        $userChannel = $event->notifiable->userChannel;

        $notification = Notification::query()
            ->with('actor.avatar')
            ->where('notifiable_type', $event->notifiable->getMorphClass())
            ->where('notifiable_id', $event->notifiable->id)
            ->where('type', $event->notificationClass)
            ->latest()
            ->first();

        if ($notification) {
            $notification = (array) NotificationResource::make($notification)->toResponse(request())->getData();

            $payload = (array) data_get($notification, 'data', $notification);

            // Broadcast to current channel
            Chat::broadcast(
                Arr::wrap($userChannel->getChannelName()),
                NotificationEvent::CREATED,
                $payload
            );
        }
    }
}
