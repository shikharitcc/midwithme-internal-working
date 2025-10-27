<?php

namespace App\Listeners;

use App\Events\MumPairRequestDeclined;
use App\Events\NotificationHidden;
use App\Models\MumPairRequest;
use App\Notifications\NewChatMessageNotification;
use App\Notifications\PairRequestSentNotification;
use App\Notifications\PairRequestUnpairedNotification;
use App\Notifications\RequestToChatNotification;
use Appetiser\Chat\Models\Message;
use Appetiser\Notification\Models\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Queue\InteractsWithQueue;

class SetNotificationsToHidden implements ShouldQueue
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
    public function handle(MumPairRequestDeclined $event): void
    {
        $messageMorphClass = (new Message)->getMorphClass();
        $mumPairRequestMorphClass = (new MumPairRequest)->getMorphClass();

        Notification::query()
            ->where('notifiable_type', $event->declinedByUser->getMorphClass())
            ->where('notifiable_id', $event->declinedByUser->getKey())
            ->whereIn('type', [
                NewChatMessageNotification::class,
                PairRequestSentNotification::class,
                PairRequestUnpairedNotification::class,
                RequestToChatNotification::class,
            ])
            ->where(function (Builder $query) use ($event, $messageMorphClass, $mumPairRequestMorphClass) {
                $query->orWhereHasMorph('subject', $messageMorphClass, function (Builder $query) use ($event) {
                    $query->withHidden();
                    $query->where('channel_id', $event->mumPairRequest->channel_id);
                });
                $query->orWhereHasMorph('subject', $mumPairRequestMorphClass, function (Builder $query) use ($event) {
                    $query->where('channel_id', $event->mumPairRequest->channel_id);
                });
            })
            ->chunk(5, function(Collection $notifications) {
                $notifications->each(function(Notification $notification) {
                    $notification->update([
                        'hidden_at' => now(),
                    ]);

                    event(new NotificationHidden($notification));
                });
            });
    }
}
