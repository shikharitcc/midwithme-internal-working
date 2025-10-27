<?php

namespace Appetiser\Chat\Actions\Channels\SendChatAlerts;

use App\Events\FirstMessageSent;
use App\Events\NewMessageToStudentMidwife;
use App\Events\SubscribeReminderEvent;
use App\Notifications\RequestToChatNotification;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\Message;

class MumChatHandler
{
    public function __construct(public bool $isFirstMessage = false, public bool $hasEventsSent = false)
    {
        
    }

    public static function init(): static
    {
        return new static();
    }

    public function handle(Channel $channel, Message $message, User $senderUser, bool $isPendingChatRequest): MumChatHandler
    {
        if ($senderUser->isMum() && $isPendingChatRequest) {
            $this->sendFirstMessage(
                message: $message,
                senderUser: $senderUser
            );
        }

        if ($senderUser->isMum() && !$this->isFirstMessage) {
            $this->sendNewMessage(
                message: $message,
                senderUser: $senderUser
            );
        }

        return $this;
    }

    private function sendFirstMessage(Message $message, User $senderUser): void
    {
        $this->isFirstMessage = true;

        event(new FirstMessageSent(
            message: $message,
            senderUser: $senderUser
        ));

        $this->hasEventsSent = true;
    }

    private function sendNewMessage(Message $message, User $senderUser): void
    {
        event(new NewMessageToStudentMidwife(
            message: $message,
            senderUser: $senderUser
        ));

        $this->hasEventsSent = true;
    }

    public function getHasEventsSent(): bool
    {
        return $this->hasEventsSent;
    }

    public function getIsFirstMessage(): bool
    {
        return $this->isFirstMessage;
    }
}