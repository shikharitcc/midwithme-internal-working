<?php

namespace App\Observers;

use App\Events\AddChecklistToUserEvent;
use App\Events\DeleteChecklistToUserEvent;
use App\Models\Mum;

class MumObserver
{
    /**
     * Handle the Mum "created" event.
     */
    public function created(Mum $mum): void
    {
        event(new AddChecklistToUserEvent($mum));
    }

    /**
     * Handle the Mum "updated" event.
     */
    public function updated(Mum $mum): void
    {
        //
    }

    public function deleting(Mum $mum): void
    {
        event(new DeleteChecklistToUserEvent($mum));
    }

    /**
     * Handle the Mum "deleted" event.
     */
    public function deleted(Mum $mum): void
    {
        //
    }

    /**
     * Handle the Mum "restored" event.
     */
    public function restored(Mum $mum): void
    {
        event(new AddChecklistToUserEvent($mum));
    }

    public function forceDeleting(Mum $mum): void
    {
        event(new DeleteChecklistToUserEvent($mum));
    }

    /**
     * Handle the Mum "force deleted" event.
     */
    public function forceDeleted(Mum $mum): void
    {
        //
    }
}
