<?php

namespace App\Observers;

use App\Events\AddChecklistToUserEvent;
use App\Events\DeleteChecklistToUserEvent;
use App\Models\Checklist;

class ChecklistObserver
{
    /**
     * Handle the Checklist "created" event.
     */
    public function created(Checklist $checklist): void
    {
        event(new AddChecklistToUserEvent($checklist));
    }

    /**
     * Handle the Checklist "updated" event.
     */
    public function updated(Checklist $checklist): void
    {
        //
    }

    public function deleting(Checklist $checklist): void
    {
        event(new DeleteChecklistToUserEvent($checklist));
    }

    /**
     * Handle the Checklist "deleted" event.
     */
    public function deleted(Checklist $checklist): void
    {
        //
    }

    /**
     * Handle the Checklist "restored" event.
     */
    public function restored(Checklist $checklist): void
    {
        event(new AddChecklistToUserEvent($checklist));
    }

    public function forceDeleting(Checklist $checklist): void
    {
        event(new DeleteChecklistToUserEvent($checklist));
    }

    /**
     * Handle the Checklist "force deleted" event.
     */
    public function forceDeleted(Checklist $checklist): void
    {
        //
    }
}
