<?php

namespace Appetiser\Chat\Actions\Channels\SendChatAlerts;

use App\Events\ChatAccepted;
use App\Events\NewMessageToMum;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\Message;

class StudentMidwifeChatHandler
{
    public function __construct(public bool $hasEventsSent = false)
    {
        
    }

    public static function init(): static
    {
        return new static();
    }

    public function handle(Channel $channel, Message $message, User $senderUser, bool $isPendingChatRequest, bool $isFirstMessage = false): StudentMidwifeChatHandler
    {
        if ($senderUser->isStudentMidwife() && $isPendingChatRequest) {
            $this->acceptChatRequest(
                channel: $channel,
                message: $message,
                senderUser: $senderUser
            );
        }

        if ($senderUser->isStudentMidwife() && !$isPendingChatRequest && !$isFirstMessage) {
            $this->sendNewMessageToMum(
                message: $message,
                senderUser: $senderUser
            );
        }

        return $this;
    }

    private function acceptChatRequest(Channel $channel, Message $message, User $senderUser): void
    {
        $channel->acceptChatRequest();

        event(new ChatAccepted(
            message: $message,
            studentMidwifeUser: $senderUser
        ));

        $this->hasEventsSent = true;
    }
    
    private function sendNewMessageToMum(Message $message, User $senderUser): void
    {
        event(new NewMessageToMum(
            message: $message,
            senderUser: $senderUser
        ));

        $this->hasEventsSent = true;
    }

    public function getHasEventsSent(): bool
    {
        return $this->hasEventsSent;
    }
}