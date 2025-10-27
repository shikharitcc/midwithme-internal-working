<?php

namespace Appetiser\Notification\Tests\Notifications;

use App\Services\NotificationDataBuilder;
use Appetiser\Auth\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LikeNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct(protected User $actor)
    {
        $this->actor = $actor;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable): array
    {
        return NotificationDataBuilder::init()
            ->setMessage("{$this->actor->full_name} liked your post.")
            ->setActor($this->actor)
            ->setSubject($notifiable)
            ->toArray();
    }
}
