<?php

namespace Appetiser\Chat\Policies;

use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Channel;
use Illuminate\Auth\Access\Response;

class ChannelPolicy
{
    public function create(User $user): Response
    {
        if ($user->isStudentMidwife()) {
            return Response::deny('You are not allowed to create a channel.');
        }

        return Response::allow();
    }

    public function view(User $user, Channel $channel): Response
    {
        if (! $channel->hasMember($user)) {
            return Response::deny('You are not a member of this channel.');
        }

        return Response::allow();
    }
}
