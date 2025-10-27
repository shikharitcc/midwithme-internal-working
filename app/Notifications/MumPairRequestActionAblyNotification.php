<?php

namespace App\Notifications;

use App\Models\MumPairRequest;
use Appetiser\Chat\Channels\Message as ChannelsMessage;
use Appetiser\Chat\Channels\UserAblyChannel;
use Appetiser\Chat\Enums\ChannelEvent;
use Appetiser\Chat\Http\Resources\ChannelResource;
use Appetiser\Chat\Models\Channel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class MumPairRequestActionAblyNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public MumPairRequest $mumPairRequest)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [UserAblyChannel::class];
    }

    public function toUserAblyChannel(mixed $user): ChannelsMessage
    {
        $payload = [];

        $channel = Channel::query()
            ->withSpecificAttributesForUser($user)
            ->with('channelRequest', 'mumPairRequest', 'currentChannelStatus')
            ->withCount(['members', 'messages'])
            ->whereNotBlockedFor($user)
            ->find($this->mumPairRequest->channel_id);

        if ($channel) {
            $payload = (array) ChannelResource::make($channel)
                ->toResponse(request())
                ->getData();

            // Payload was double wrapped in data.
            $payload = (array) data_get($payload, 'data', $payload);
        }

        return (new ChannelsMessage)
            ->setEvent(ChannelEvent::UPDATED)
            ->setPayload($payload);
    }
}
