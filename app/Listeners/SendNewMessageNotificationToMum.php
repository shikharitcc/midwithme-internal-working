<?php

namespace App\Listeners;

use App\Enums\NotificationSettingCode;
use App\Events\NewMessageToMum;
use App\Notifications\Mum\NewChatMessageNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Message;
use Illuminate\Queue\InteractsWithQueue;

class SendNewMessageNotificationToMum implements ShouldQueue
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(NewMessageToMum $event): void
    {
        /** @var Message $message */
        $message = $event->message;

        /** @var User $studentMidwifeUser */
        $studentMidwifeUser = $event->senderUser;

        $notification = new NewChatMessageNotification(
            message: $message,
            studentMidwifeUser: $studentMidwifeUser
        );

        $studentMidwifeUser->sendNotificationToChatCounterpartUserControlledFromTheirSetting(
            message: $message,
            notificationSettingCode: NotificationSettingCode::MUM_NEW_MESSAGES_FROM_EXISTING_CONNECTIONS,
            notification: $notification
        );
    }
}
