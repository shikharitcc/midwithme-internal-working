<?php

namespace App\Listeners;

use App\Events\DeleteChecklistToUserEvent;
use App\Models\Checklist;
use App\Models\Mum;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;

class DeleteChecklistToUserListener implements ShouldQueue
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
    public function handle(DeleteChecklistToUserEvent $event): void
    {
        DB::transaction(function () use ($event) {
            if ($event->data instanceof Checklist) {
                $event->data->mums()->detach();
            }
            if ($event->data instanceof Mum) {
                $event->data->checklists()->detach();
            }
        });
    }
}
