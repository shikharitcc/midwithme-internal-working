<?php

namespace App\Notifications\Ably;

use Appetiser\Chat\Channels\Message as ChannelsMessage;
use Appetiser\Chat\Channels\UserAblyChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class UserChannelMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public string $event, public array $subject)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [UserAblyChannel::class];
    }

    public function toUserAblyChannel(mixed $user): ChannelsMessage
    {
        return (new ChannelsMessage)
            ->setEvent($this->event)
            ->setPayload($this->subject);
    }
}
