<?php

namespace App\Listeners;

use App\Enums\UserType;
use App\Events\SubscribeReminderEvent;
use Appetiser\Auth\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;

class SubscribeReminderListener implements ShouldQueue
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
    public function handle(SubscribeReminderEvent $event): void
    {
        $channel = $event->channel;

        /** @var Member $studentMidwifeMember */
        $studentMidwifeMember = $channel->members()
            ->whereHas('model', function (Builder $query) {
                $query->where('accountable_type', UserType::STUDENT_MIDWIFE);
                $query->hasNoActiveSubscription();
            })
            ->first();

        if (! $studentMidwifeMember) {
            return;
        }

        /** @var User $studentMidwifeUser */
        $studentMidwifeUser = $studentMidwifeMember->model;

        $studentMidwifeUser->sendSubscribeReminderNotification($channel);
    }
}
