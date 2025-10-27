<?php

namespace App\Listeners;

use App\Enums\NotificationSettingCode;
use App\Events\NewMessageToStudentMidwife;
use App\Notifications\StudentMidwife\NewChatMessageNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Appetiser\Chat\Models\Message;
use Appetiser\Auth\Models\User;
use Illuminate\Queue\InteractsWithQueue;

class SendNewMessageNotificationToStudentMidwife implements ShouldQueue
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
    public function handle(NewMessageToStudentMidwife $event): void
    {
        /** @var Message $message */
        $message = $event->message;

        /** @var User $mumUser */
        $mumUser = $event->senderUser;

        $notification = new NewChatMessageNotification(
            message: $message,
            mumUser: $mumUser
        );

        $mumUser->sendNotificationToChatCounterpartUserControlledFromTheirSetting(
            message: $message,
            notificationSettingCode: NotificationSettingCode::STUDENT_MIDWIFE_REPLIES_FROM_EXISTING_CONNECTIONS,
            notification: $notification
        );
    }
}
