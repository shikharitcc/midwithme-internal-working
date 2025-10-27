<?php

namespace App\Policies;

use App\Models\MumChecklist;
use Appetiser\Auth\Models\User;
use Illuminate\Auth\Access\Response;

class MumChecklistPolicy
{
    public function setDone(User $user, MumChecklist $mumChecklist, bool $isDone): Response
    {
        if ($isDone && $mumChecklist->isDone()) {
            return Response::deny('Checklist is already set to done.');
        }

        if (! $isDone && ! $mumChecklist->isDone()) {
            return Response::deny('Checklist is already set to undone.');
        }

        return Response::allow();
    }
}
