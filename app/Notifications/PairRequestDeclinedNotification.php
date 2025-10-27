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

class PairRequestDeclinedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public MumPairRequest $mumPairRequest, public User $declinedByUser)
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
            ->subject('Your pair request has been declined.')
            ->markdown('mail.mum.pair-request-declined', [
                'respondUrl' => config('app.frontend_url')."/student-midwives",
                'studentMidwifeUser' => $this->declinedByUser,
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
            ->setMessage('Has declined pair request')
            ->setSubject($this->mumPairRequest)
            ->setActor($this->declinedByUser)
            ->toArray();
    }
}
