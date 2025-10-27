<?php

namespace App\Notifications;

use App\Enums\NotificationSettingCode;
use App\Models\MumPairRequest;
use App\Services\NotificationDataBuilder;
use Appetiser\Auth\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PairRequestAcceptedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public MumPairRequest $mumPairRequest, public User $acceptedByUser)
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
        $channels = ['database'];

        $userNotificationSetting = $notifiable->findUserNotificationSetting(
            notificationSettingCode: NotificationSettingCode::MUM_PAIR_REQUEST_UPDATES
        );

        if ($userNotificationSetting->is_email_enabled) {
            $channels = [...$channels, 'mail'];
        }

        return $channels;
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your pair request has been accepted!')
            ->markdown('mail.mum.pair-request-accepted', [
                'respondUrl' => config('app.frontend_url')."/messages?id={$this->mumPairRequest->channel_id}",
                'studentMidwifeUser' => $this->acceptedByUser,
            ]);
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return NotificationDataBuilder::init()
            ->setMessage("Congratulations! You've paired with {$this->acceptedByUser->primary_name}")
            ->setSubject($this->mumPairRequest)
            ->setActor($this->acceptedByUser)
            ->setUrl("/messages?id={$this->mumPairRequest->channel_id}")
            ->setButtonText('Chat')
            ->toArray();
    }
}
