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

class PairRequestSentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public MumPairRequest $mumPairRequest, public User $mumUser) 
    {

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
            notificationSettingCode: NotificationSettingCode::STUDENT_MIDWIFE_PAIR_REQUESTS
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
            ->subject('A mum-to-be sent you a pair request!')
            ->markdown('mail.student-midwife.mum-pair-request', [
                'respondUrl' => config('app.frontend_url')."/messages?id={$this->mumPairRequest->channel_id}",
                'mumUser' => $this->mumUser,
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
            ->setMessage('Requested to pair with you')
            ->setSubject($this->mumPairRequest)
            ->setActor($this->mumUser)
            ->setUrl("/messages?id={$this->mumPairRequest->channel_id}")
            ->setButtonText("Respond to {$this->mumUser->primary_name}")
            ->toArray();
    }
}
