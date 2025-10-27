<?php

namespace App\Listeners;

use App\Enums\ChatMessageType;
use App\Enums\IconUrl;
use App\Events\MumPairRequestAccepted;
use App\Services\ChatMessageAlertBuilder;
use Appetiser\Chat\Models\Channel;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendCongratsAlert implements ShouldQueue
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
    public function handle(MumPairRequestAccepted $event): void
    {
        /** @var \App\Models\MumPairRequest $pairRequest */
        $pairRequest = $event->mumPairRequest->load(['mum', 'studentMidwife', 'channel']);
        /** @var \Appetiser\Auth\Models\User $mumUser */
        $mumUser = $pairRequest->mum->account;
        /** @var \Appetiser\Auth\Models\User $midwifeUser */
        $midwifeUser = $pairRequest->studentMidwife->account;
        /** @var Channel $channel */
        $channel = $pairRequest->channel;

        $alreadySharing = (bool) $pairRequest->mum->is_checklist_shared;

        [$short, $full] = $alreadySharing
            ? ['Paired - checklist already shared',
                'Congrats! You’re now paired and already sharing your checklist.']
            : ['Paired - share your checklist',
                'Congrats! You’re now paired. You can start sharing your checklist by opening it and enabling sharing.'];

        $mumAlert = ChatMessageAlertBuilder::init()
            ->setShortText($short)
            ->setFullText($full)
            ->setIconUrl(IconUrl::USER_CHECK)

            ->addExtra('is_checklist_shared', $alreadySharing)
            ->when(! $alreadySharing, fn ($b) => $b->addExtra('cta', [
                'label' => 'Share checklist',
                'action' => 'share_checklist',
            ]))
            ->toJson();

        $channel->sendMessage(
            senderUser: $mumUser,
            data: $mumAlert,
            type: ChatMessageType::JSON,
            isOnlyShownToSender: true,
        );

        $midwifeAlert = ChatMessageAlertBuilder::init()
            ->setShortText('Paired')
            ->setFullText('Congrats! You’re now paired.')
            ->setIconUrl(IconUrl::USER_CHECK)
            ->toJson();

        $channel->sendMessage(
            senderUser: $midwifeUser,
            data: $midwifeAlert,
            type: ChatMessageType::JSON,
            isOnlyShownToSender: true,
        );
    }
}
