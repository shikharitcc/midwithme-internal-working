<?php

namespace App\Listeners;

use App\Enums\ChatMessageType;
use App\Enums\IconUrl;
use App\Events\MumPairRequestUnpaired;
use App\Services\ChatMessageAlertBuilder;
use Appetiser\Chat\Models\Channel;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendUnpairedAlert implements ShouldQueue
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
    public function handle(MumPairRequestUnpaired $event): void
    {
        $mumPairRequest = $event->mumPairRequest;

        $unpairedByUser = $event->unpairedByUser;

        /** @var Channel $channel */
        $channel = $mumPairRequest->channel;

        $chatMessageAlert = ChatMessageAlertBuilder::init()
            ->setShortText('You have been unpaired.')
            ->setFullText('You have been unpaired.')
            ->setIconUrl(IconUrl::LINK_BROKEN)
            ->toJson();

        $channel->sendMessage(
            senderUser: $unpairedByUser,
            data: $chatMessageAlert,
            type: ChatMessageType::JSON,
        );
    }
}
