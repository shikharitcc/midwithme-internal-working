<?php

namespace App\Listeners;

use App\Enums\ChatMessageType;
use App\Enums\IconUrl;
use App\Events\PairRequestSent;
use App\Services\ChatMessageAlertBuilder;
use Appetiser\Chat\Models\Channel;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendPairRequestAlertToMum implements ShouldQueue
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
    public function handle(PairRequestSent $event): void
    {
        $mumPairRequest = $event->mumPairRequest;

        /** @var Channel $channel */
        $channel = $mumPairRequest->channel;

        $chatMessageAlert = ChatMessageAlertBuilder::init()
            ->setShortText('You sent a request to pair.')
            ->setFullText('You sent a request to pair with this student midwife.')
            ->setIconUrl(IconUrl::ARROW_UP)
            ->toJson();

        $channel->sendMessage(
            senderUser: $mumPairRequest->mum->account,
            data: $chatMessageAlert,
            type: ChatMessageType::JSON,
            isOnlyShownToSender: true,
        );
    }
}
