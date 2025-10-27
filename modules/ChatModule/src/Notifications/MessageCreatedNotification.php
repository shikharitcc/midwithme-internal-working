<?php

namespace Appetiser\Chat\Notifications;

use Appetiser\Chat\Channels\Message as ChannelsMessage;
use Appetiser\Chat\Channels\UserAblyChannel;
use Appetiser\Chat\Http\Resources\MessageResource;
use Appetiser\Chat\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class MessageCreatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Message $message, protected string $event) {}

    public function via(mixed $notifiable): array
    {
        return [UserAblyChannel::class];
    }

    public function toUserAblyChannel(mixed $user): ChannelsMessage
    {
        $message = (array) MessageResource::make($this->message)->toResponse(request())->getData();

        return (new ChannelsMessage)
            ->setEvent($this->event)
            ->setPayload($message);
    }
}
