<?php

namespace App\Listeners;

use App\Enums\ChatMessageType;
use App\Enums\IconUrl;
use App\Events\MumPairRequestDeclined;
use App\Services\ChatMessageAlertBuilder;
use Appetiser\Chat\Models\Channel;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendDeclinedAlert implements ShouldQueue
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
    public function handle(MumPairRequestDeclined $event): void
    {
        $mumPairRequest = $event->mumPairRequest;

        $declinedByUser = $event->declinedByUser;

        /** @var Channel $channel */
        $channel = $mumPairRequest->channel;

        $chatMessageAlert = ChatMessageAlertBuilder::init()
            ->setShortText('This student has chosen not to pair. Feel free to explore others who are available.')
            ->setFullText('This student has chosen not to pair. Feel free to explore others who are available.')
            ->setIconUrl(IconUrl::INFO_CIRCLE)
            ->toJson();

        $channel->sendMessage(
            senderUser: $declinedByUser,
            data: $chatMessageAlert,
            type: ChatMessageType::JSON,
            isOnlyShownToRecipient: true,
        );
    }
}
