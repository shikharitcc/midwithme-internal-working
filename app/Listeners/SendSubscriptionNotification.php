<?php

namespace App\Listeners;

use App\Enums\UserType;
use App\Events\FirstMessageSent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Appetiser\Chat\Models\Message;
use Appetiser\Chat\Models\Channel;
use Appetiser\Auth\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Queue\InteractsWithQueue;

class SendSubscriptionNotification implements ShouldQueue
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
        /** @var Message $message */
        $message = $event->message;

        /** @var Channel $channel */
        $channel = $message->channel;

        /** @var Member $studentMidwifeMember */
        $studentMidwifeMember = $channel->members()
            ->whereHas('model', function (Builder $query) {
                $query->where('accountable_type', UserType::STUDENT_MIDWIFE);
            })
            ->first();

        /** @var User $studentMidwifeUser */
        $studentMidwifeUser = $studentMidwifeMember->model;

        if (! $studentMidwifeUser->subscribed() && !$channel->subscribe_reminder_last_sent_at) {
            $studentMidwifeUser->sendSubscribeReminderNotification($channel);
        }

        if ($studentMidwifeUser->subscribed()) {
            $studentMidwifeUser->sendSubscribedNotification($channel);
        }
    }
}
