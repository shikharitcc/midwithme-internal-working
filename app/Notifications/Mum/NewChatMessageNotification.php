<?php

namespace App\Notifications\Mum;

use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewChatMessageNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(private Message $message, private User $studentMidwifeUser)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(User $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('A student has replied to your message.')
            ->markdown('mail.mum.new-message', [
                'respondUrl' => config('app.frontend_url')."/messages?id={$this->message->channel_id}",
                'studentMidwifeUser' => $this->studentMidwifeUser
            ]);
    }
}
