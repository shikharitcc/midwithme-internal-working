<?php

namespace App\Notifications\Ably;

use App\Enums\UserChannelEvent;
use App\Http\Resources\UserChannelResource;
use App\Models\UserChannel;
use Appetiser\Chat\Channels\Message as ChannelsMessage;
use Appetiser\Chat\Channels\UserAblyChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;

class UserChannelNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public string $event, public array $subject)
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

        /** @var UserChannel $userchannel */
        $userChannel = $user->userChannel;

        $userChannel->event = $this->event;
        $userChannel->subject = $this->subject;

        if ($userChannel) {
            $userChannel = (array) UserChannelResource::make($userChannel)
                ->toResponse(request())
                ->getData();

            $payload = (array) data_get($userChannel, 'data', $userChannel);
        }

        return (new ChannelsMessage)
            ->setEvent(UserChannelEvent::UPDATED)
            ->setPayload($payload);
    }
}
