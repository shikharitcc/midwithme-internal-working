<?php

namespace Appetiser\Auth\Models\Traits\InteractsWithUserNotificationSettings;

use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Message;
use Appetiser\Chat\Models\Channel;
use Illuminate\Notifications\Notification;

trait CanSendChatNotificationToCounterpartUser
{
    public function sendNotificationToChatCounterpartUserControlledFromTheirSetting(Message $message, string $notificationSettingCode, Notification $notification): void
    {
        /** @var User $sentByUser */
        $sentByUser = $this;

        /** @var Channel $channel */
        $channel = $message->channel;

        /** @var User $counterpartUser */
        $counterpartUser = $channel->getCounterpartUser(
            withoutUser: $sentByUser
        );

        $counterpartUserNotificationSetting = $counterpartUser->findUserNotificationSetting(
            notificationSettingCode: $notificationSettingCode
        );

        if ($counterpartUserNotificationSetting?->is_email_enabled) {
            $counterpartUser->notify($notification);
        }
    }
}