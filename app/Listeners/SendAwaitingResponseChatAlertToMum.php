<?php

namespace App\Listeners;

use App\Enums\ChatMessageType;
use App\Enums\IconUrl;
use App\Events\FirstMessageSent;
use App\Services\ChatMessageAlertBuilder;
use Appetiser\Chat\Models\Channel;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendAwaitingResponseChatAlertToMum implements ShouldQueue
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
        $message = $event->message;

        /** @var Channel $channel */
        $channel = $message->channel;

        $chatMessageAlert = ChatMessageAlertBuilder::init()
            ->setShortText('Chat request sent. Awaiting response.')
            ->setFullText('Awaiting response from Student Midwife. Once they respond, you can send a pair request.')
            ->setIconUrl(IconUrl::CLOCK_CIRCLE)
            ->toJson();

        $channel->sendMessage(
            senderUser: $message->sender->model,
            data: $chatMessageAlert,
            type: ChatMessageType::JSON,
            isOnlyShownToSender: true,
        );
    }
}
