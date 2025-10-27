<?php

namespace App\Listeners;

use App\Enums\ChatMessageType;
use App\Enums\IconUrl;
use App\Events\ChatAccepted;
use App\Services\ChatMessageAlertBuilder;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\Member;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendCanNowChatAlertToStudentMidwife implements ShouldQueue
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
    public function handle(ChatAccepted $event): void
    {
        $message = $event->message;

        /** @var Channel $channel */
        $channel = $message->channel;

        /** @var Member $member */
        $member = $channel->getPrivateChannelMember();

        $chatMessageAlert = ChatMessageAlertBuilder::init()
            ->setShortText('You can now chat.')
            ->setFullText('You can now chat.')
            ->setIconUrl(IconUrl::CHECK)
            ->toJson();

        $channel->sendMessage(
            senderUser: $member->model,
            data: $chatMessageAlert,
            type: ChatMessageType::JSON,
            isOnlyShownToSender: true,
        );
    }
}
