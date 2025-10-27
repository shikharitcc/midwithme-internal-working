<?php

namespace Appetiser\Chat\Actions\Channels\SendChatAlerts\Traits;

use App\Notifications\NewChatMessageNotification;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\Message;

trait InAppNotificationToCounterpartMemberHandler
{
    protected function sendInAppMessageNotificationToCounterpartMember(Channel $channel, Message $message, User $senderUser): void
    {
        /** @var User $counterpartUser */
        $counterpartUser = $channel->getCounterpartUser(
            withoutUser: $senderUser
        );

        $counterpartUser?->sendNotification(
            notificationInstance: new NewChatMessageNotification($message),
            notificationClass: NewChatMessageNotification::class
        );
    }
}