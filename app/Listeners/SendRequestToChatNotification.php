<?php

namespace App\Listeners;

use App\Events\FirstMessageSent;
use App\Notifications\RequestToChatNotification;
use Appetiser\Chat\Models\Message;
use Appetiser\Auth\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendRequestToChatNotification implements ShouldQueue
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
    public function handle(FirstMessageSent $event): void
    {
        /** @var Message $message */
        $message = $event->message;

        /** @var User $mumUser */
        $mumUser = $event->senderUser;

        /** @var Member $studentMidwifeMember */
        $studentMidwifeMember = $message->channel->members()
            ->withoutUser($mumUser)
            ->first();

        /** @var User $studentMidwifeUser */
        $studentMidwifeUser = $studentMidwifeMember->model;

        $studentMidwifeUser->sendNotification(
            notificationInstance: new RequestToChatNotification($message, $mumUser),
            notificationClass: RequestToChatNotification::class
        );
    }
}
