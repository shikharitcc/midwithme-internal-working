<?php

namespace App\Policies;

use App\Models\Mum;
use Appetiser\Auth\Models\User;
use Illuminate\Auth\Access\Response;

class MumPolicy
{
    public function shareChecklist(User $user, Mum $mum, bool $isShared): Response
    {
        if ($isShared && $mum->is_checklist_shared) {
            return Response::deny('Checklist is already shared.');
        }

        if (! $isShared && ! $mum->is_checklist_shared) {
            return Response::deny('Checklist is already unshared.');
        }

        return Response::allow();
    }
}
