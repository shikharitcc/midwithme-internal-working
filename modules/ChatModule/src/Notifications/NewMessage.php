<?php

namespace Appetiser\Chat\Notifications;

use Appetiser\Chat\Channels\Message as ChannelsMessage;
use Appetiser\Chat\Channels\UserAblyChannel;
use Appetiser\Chat\Enums\ChannelEvent;
use Appetiser\Chat\Http\Resources\ChannelResource;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\Message;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class NewMessage extends Notification implements ShouldQueue
{
    use Queueable;

    protected Message $message;

    public function __construct(Message $message)
    {
        $this->message = $message;
    }

    public function via(mixed $notifiable): array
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
            ->find($this->message->channel_id);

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
