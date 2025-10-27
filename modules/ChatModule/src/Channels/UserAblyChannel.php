<?php

namespace Appetiser\Chat\Channels;

use Ably\AblyRest;
use Illuminate\Notifications\Notification;
use RuntimeException;

class UserAblyChannel
{
    /**
     * The AblyRest SDK instance.
     */
    protected AblyRest $ably;

    public function __construct(AblyRest $ably)
    {
        $this->ably = $ably;
    }

    /**
     * @throws \Throwable
     */
    public function send(mixed $notifiable, Notification $notification): bool|array
    {
        if (! ($channel = $notifiable->routeNotificationFor('userAblyChannel', $notification))) {
            return [];
        }

        if (! method_exists($notification, 'toUserAblyChannel')) {
            throw new RuntimeException('Notification is missing toUserAblyChannel method.');
        }

        $message = $notification->toUserAblyChannel($notifiable);

        throw_if(blank($message->getEvent()), RuntimeException::class, 'No event name was specified!');

        $payload = $message->getPayload();

        if (filled($payload)) {
            return $this->ably->channels->get($channel)->publish($message->getEvent(), $payload);
        }

        return [];
    }
}
