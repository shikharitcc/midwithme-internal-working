<?php

namespace App\Listeners;

use App\Enums\ChatMessageType;
use App\Enums\IconUrl;
use App\Events\PairRequestSent;
use App\Services\ChatMessageAlertBuilder;
use Appetiser\Chat\Models\Channel;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendPairRequestAlertToStudentMidwife implements ShouldQueue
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
            ->setShortText("{$mumPairRequest->mum->account->primary_name} would like to pair with you.")
            ->setFullText("{$mumPairRequest->mum->account->primary_name} would like to pair with you.")
            ->setIconUrl(IconUrl::USER_PLUS)
            ->toJson();

        $channel->sendMessage(
            senderUser: $mumPairRequest->studentMidwife->account,
            data: $chatMessageAlert,
            type: ChatMessageType::JSON,
            isOnlyShownToSender: true,
        );
    }
}
