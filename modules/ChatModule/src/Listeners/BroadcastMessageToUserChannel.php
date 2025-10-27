<?php

namespace Appetiser\Chat\Listeners;

use App\Enums\UserChannelEvent;
use App\Notifications\Ably\UserChannelMessageNotification;
use Appetiser\Chat\Models\Message;
use Appetiser\Chat\Models\Member;
use Appetiser\Chat\Events\MessageCreated;
use Appetiser\Chat\Http\Resources\MemberResource;
use Appetiser\Chat\Models\Traits\BroadcastToChannel;
use Illuminate\Contracts\Queue\ShouldQueue;

class BroadcastMessageToUserChannel implements ShouldQueue
{
    use BroadcastToChannel;

    public function handle(MessageCreated $event): void
    {
        if (config('app.env') === 'testing') {
            return;
        }

        /** @var Message $message */
        $message = $event->message;

        /** @var Member $messageRecipientMember */
        $messageRecipientMember = $message->channel
            ->members()
            ->where('model_id', '!=', $message->sender->model_id)
            ->first();

        $messageRecipientMember->model->notify(new UserChannelMessageNotification(
            event: UserChannelEvent::MESSAGE_CREATED,
            subject: $this->covertToResourceArray($messageRecipientMember)
        ));
    }

    private function covertToResourceArray(Member $member): array
    {
        $member->model->append('unread_messages_count');

        $memberSubject = MemberResource::make($member)
            ->toResponse(request())
            ->getData();
        
        return (array) data_get($memberSubject, 'data', $memberSubject);
    }
}
