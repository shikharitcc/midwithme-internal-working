<?php

namespace Tests\Feature\Api\V1\Traits;

use Appetiser\Auth\Models\User;
use Appetiser\Chat\Actions\Channels\EstablishDirectChat;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\Message;

trait WithFakeChatChannel
{
    public function createChannel(User $mumUser, User $studentMidwifeUser, bool $hasDefaultMessage = false, bool $mumSendMessage = false)
    {
        /** @var Channel $channel */
        $channel = (new EstablishDirectChat)
            ->withInitiator($mumUser)
            ->withMembers($studentMidwifeUser->id)
            ->execute();

        if ($hasDefaultMessage) {
            $defaultMessage = (new Message)->defaultMessage($studentMidwifeUser->primary_name);
            $channel->sendMessage($mumUser, $defaultMessage);
        }

        if ($mumSendMessage) {
            $defaultMessage = (new Message)->defaultMessage($mumUser->primary_name);
            $channel->sendMessage($studentMidwifeUser, $defaultMessage);
        }

        return $channel;
    }

    private function acceptChannelRequest(Channel $channel)
    {
        return $channel->channelRequest()->update([
            'accepted_at' => now(),
        ]);
    }
}
