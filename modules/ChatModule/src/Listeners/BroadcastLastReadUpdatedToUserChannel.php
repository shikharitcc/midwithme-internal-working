<?php

namespace Appetiser\Chat\Listeners;

use App\Enums\UserChannelEvent;
use App\Notifications\Ably\UserChannelMessageNotification;
use Appetiser\Chat\Models\Member;
use Appetiser\Chat\Events\LastReadUpdated;
use Appetiser\Chat\Http\Resources\MemberResource;
use Appetiser\Chat\Models\Traits\BroadcastToChannel;
use Illuminate\Contracts\Queue\ShouldQueue;

class BroadcastLastReadUpdatedToUserChannel implements ShouldQueue
{
    use BroadcastToChannel;

    public function handle(LastReadUpdated $event): void
    {
        if (config('app.env') === 'testing') {
            return;
        }

        /** @var Member $readByMember */
        $readByMember = $event->readByMember;

        $readByMember->model->notify(new UserChannelMessageNotification(
            event: UserChannelEvent::MESSAGE_READ,
            subject: $this->covertToResourceArray($readByMember)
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
