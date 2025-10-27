<?php

namespace Appetiser\Auth\Models\Traits\InteractsWithUserNotificationSettings;

use App\Enums\NotificationSettingCode;
use App\Notifications\StudentMidwifeSubscribedNotification;
use App\Notifications\StudentMidwifeSubscribeNotification;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Message;
use Appetiser\Chat\Models\Channel;
use Illuminate\Notifications\Notification;

trait CanSendSubscribeNotificationToStudentMidwife
{
    public function sendSubscribeReminderNotification(Channel $channel): void
    {
        $userNotificationSetting = $this->findUserNotificationSetting(
            notificationSettingCode: NotificationSettingCode::STUDENT_MIDWIFE_CONNECTION_REQUESTS_FROM_MUMS_TO_BE
        );

        if ($userNotificationSetting->is_email_enabled) {
            $this->notify(new StudentMidwifeSubscribeNotification($channel));

            $channel->update([
                'subscribe_reminder_last_sent_at' => now(),
            ]);
        }
    }

    public function sendSubscribedNotification(Channel $channel): void
    {
        $userNotificationSetting = $this->findUserNotificationSetting(
            notificationSettingCode: NotificationSettingCode::STUDENT_MIDWIFE_CONNECTION_REQUESTS_FROM_MUMS_TO_BE
        );

        if ($userNotificationSetting->is_email_enabled) {
            $this->notify(new StudentMidwifeSubscribedNotification($channel));
        }
    }
}