<?php

namespace App\Listeners;

use App\Events\AddChecklistToUserEvent;
use App\Models\Checklist;
use App\Models\Mum;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;

class AddChecklistToUserListener implements ShouldQueue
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
    public function handle(AddChecklistToUserEvent $event): void
    {
        DB::transaction(function () use ($event) {
            if ($event->data instanceof Checklist) {
                $mums = Mum::all()->map(fn ($mum) => $mum->id);
                $event->data->mums()->sync($mums);
            }
            if ($event->data instanceof Mum) {
                $checklists = Checklist::all()->map(fn ($checklist) => $checklist->id);
                $event->data->checklists()->sync($checklists);
            }
        });
    }
}
