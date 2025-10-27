<?php

namespace App\Listeners;

use App\Enums\NotificationSettingCode;
use App\Events\ChatAccepted;
use App\Notifications\Mum\FirstResponseNotification;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\Member;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Message;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendRepliedConnectionRequestToMum implements ShouldQueue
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
    public function handle(ChatAccepted $event): void
    {
        /** @var Message $message */
        $message = $event->message;

        /** @var User $studentMidwifeUser */
        $studentMidwifeUser = $event->studentMidwifeUser;
        
        $notification = new FirstResponseNotification(
            channel: $message->channel,
            studentMidwifeUser: $studentMidwifeUser
        );

        $studentMidwifeUser->sendNotificationToChatCounterpartUserControlledFromTheirSetting(
            message: $message,
            notificationSettingCode: NotificationSettingCode::MUM_NEW_MESSAGES_FROM_NEW_CONNECTIONS,
            notification: $notification
        );
    }
}
