<?php

namespace App\Notifications;

use App\Models\MumPairRequest;
use App\Services\NotificationDataBuilder;
use Appetiser\Auth\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class PairRequestUnpairedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public MumPairRequest $mumPairRequest, public User $unpairedByUser)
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
            ->setMessage('Has unpaired with you')
            ->setSubject($this->mumPairRequest)
            ->setActor($this->unpairedByUser)
            ->toArray();
    }
}
