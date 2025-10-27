<?php

namespace Appetiser\Chat\Actions\Channels;

use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\ChannelStatus;
use Illuminate\Support\Facades\DB;

class ReactivateChannelIfMumRequestedChatAgain
{
    public static function init()
    {
        return new static;
    }

    public function execute(User $user, Channel $channel): void
    {
        DB::transaction(function () use ($user, $channel) {
            /** @var ChannelStatus $channelStatus */
            $channelStatus = $channel->currentChannelStatus;

            if ($user->isMum() && $channelStatus->isDisabled()) {
                $channel->setStatusActive();

                $channel->resetChannelRequest();
            }
        });
    }
}
