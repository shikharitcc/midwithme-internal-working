<?php

namespace App\Notifications;

use App\Services\NotificationDataBuilder;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RequestToChatNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Message $message, public User $senderUser)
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
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return NotificationDataBuilder::init()
            ->setMessage('Requested to chat with you')
            ->setSubject($this->message)
            ->setActor($this->senderUser)
            ->setUrl("/messages?id={$this->message->channel->id}")
            ->setButtonText('Chat')
            ->toArray();
    }
}
