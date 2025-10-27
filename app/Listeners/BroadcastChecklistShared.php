<?php

namespace App\Listeners;

use App\Events\ChecklistShared;
use App\Notifications\Ably\ChecklistSharedNotification;
use Appetiser\Auth\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;

class BroadcastChecklistShared implements ShouldQueue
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
    public function handle(ChecklistShared $event): void
    {
        if (config('app.env') === 'testing') {
            return;
        }

        /** @var \App\Models\MumPairRequest $pairRequest */
        $pairRequest = $event->mumPairRequest->load(['mum', 'channel', 'studentMidwife.account']);

        $pairRequest->channel->broadcastToChannel(
            event: 'checklist:shared_status_changed',
            payload: [
                'mum_id' => $pairRequest->mum_id,
                'is_checklist_shared' => (bool) $pairRequest->mum->is_checklist_shared,
            ],
        );

        /** @var User $studentMidwifeUser */
        $studentMidwifeUser = $pairRequest->studentMidwife->account;

        $studentMidwifeUser->notify(new ChecklistSharedNotification($pairRequest));
    }
}
