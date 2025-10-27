<?php

namespace App\Notifications;

use App\Services\NotificationDataBuilder;
use Appetiser\Chat\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewChatMessageNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Message $message)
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
            ->setMessage('Sent you a message')
            ->setSubject($this->message)
            ->setActor($this->message->sender->model)
            ->setUrl("/messages?id={$this->message->channel_id}")
            ->setButtonText('Chat')
            ->toArray();
    }
}
