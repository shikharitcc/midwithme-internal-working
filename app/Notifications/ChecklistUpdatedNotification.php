<?php

namespace App\Notifications;

use App\Enums\NotificationSettingCode;
use App\Models\MumChecklist;
use App\Models\MumPairRequest;
use App\Services\NotificationDataBuilder;
use Appetiser\Auth\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ChecklistUpdatedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public MumChecklist $mumChecklist, public MumPairRequest $mumPairRequest)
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
            notificationSettingCode: NotificationSettingCode::STUDENT_MIDWIFE_PAIRED_MUMS_TO_BE_PREGNANCY_CHECKLIST_UPDATES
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
            ->subject('A paired mum-to-be just updated their pregnancy checklist.')
            ->markdown('mail.student-midwife.checklist-update', [
                'respondUrl' => config('app.frontend_url')."/mums/checklist/{$this->mumPairRequest->channel_id}",
                'mumUser' => $this->mumChecklist->mum->account,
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
            ->setMessage('Updated her checklist')
            ->setSubject($this->mumChecklist)
            ->setActor($this->mumChecklist->mum->account)
            ->setUrl("/mums/checklist/{$this->mumPairRequest->channel_id}")
            ->setButtonText('See checklist')
            ->toArray();
    }
}
