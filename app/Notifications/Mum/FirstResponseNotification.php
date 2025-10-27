<?php

namespace App\Notifications\Mum;

use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Channel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class FirstResponseNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(private Channel $channel, private User $studentMidwifeUser)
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
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('A student has replied to your connection request!')
            ->markdown('mail.mum.first-response', [
                'respondUrl' => config('app.frontend_url')."/messages?id={$this->channel->id}",
                'studentMidwifeUser' => $this->studentMidwifeUser
            ]);
    }
}
