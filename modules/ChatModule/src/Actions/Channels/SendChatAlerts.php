<?php

namespace Appetiser\Chat\Actions\Channels;

use Appetiser\Auth\Models\User;
use Appetiser\Chat\Actions\Channels\SendChatAlerts\MumChatHandler;
use Appetiser\Chat\Actions\Channels\SendChatAlerts\StudentMidwifeChatHandler;
use Appetiser\Chat\Actions\Channels\SendChatAlerts\Traits\InAppNotificationToCounterpartMemberHandler;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\Message;

class SendChatAlerts
{
    use InAppNotificationToCounterpartMemberHandler;

    public static function init()
    {
        return new static;
    }

    public function execute(User $senderUser, Channel $channel, Message $message): bool
    {
        $isPendingChatRequest = $channel->findPendingChatRequestQuery()->exists();

        $isFirstMessage = false;

        $mumNotificationHandler = MumChatHandler::init()
            ->handle(
                channel: $channel, 
                message: $message,
                senderUser: $senderUser,
                isPendingChatRequest: $isPendingChatRequest
            );

        $isFirstMessage = $mumNotificationHandler->getIsFirstMessage();

        $studentMidwifeNotifcationHandler = StudentMidwifeChatHandler::init()
            ->handle(
                channel: $channel, 
                message: $message,
                senderUser: $senderUser,
                isPendingChatRequest: $isPendingChatRequest,
                isFirstMessage: $isFirstMessage
            );

        if (! $isFirstMessage) {
            $this->sendInAppMessageNotificationToCounterpartMember(
                channel: $channel,
                message: $message,
                senderUser: $senderUser,
            );
        }

        return $mumNotificationHandler->getHasEventsSent() || $studentMidwifeNotifcationHandler->getHasEventsSent();
    }
}
