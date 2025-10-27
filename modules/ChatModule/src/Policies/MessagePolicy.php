<?php

namespace Appetiser\Chat\Policies;

use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\ChannelStatus;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Auth\Access\Response;

class MessagePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user, Channel $channel): bool
    {
        return $channel->hasMember($user);
    }

    public function create(User $user, Channel $channel): Response
    {
        /** @var ChannelStatus $channelStatus */
        $channelStatus = $channel->currentChannelStatus;

        $channel->load([
            'members' => function ($query) use ($user) {
                $query->withoutUser($user);
                $query->limit(1);
            },
        ]);

        /** @var Member $member */
        $member = $channel->members->first();

        if (! $channel->hasMember($user)) {
            return Response::deny('You are not a member of this channel.');
        }

        if ($user->isStudentMidwife() && !$user->subscribed()) {
            return Response::deny('You are not subscribed.');
        }

        if ($user->isStudentMidwife() && $channelStatus->isDisabled()) {
            return Response::deny('This chat is disabled.');
        }

        if ($user->isMum() && $user->accountable->checkIfMumIsPairedButNotToCurrentChatChannel($channel)) {
            return Response::deny('You are not allowed to send messages to this channel.');
        }

        if ($user->isStudentMidwife() && $member->model->isMum() && $member->model->accountable->checkIfMumIsPairedButNotToCurrentChatChannel($channel)) {
            return Response::deny('Mum is already paired with another student midwife. You are not allowed to send messages to this channel.');
        }

        return Response::allow();
    }

    public function createDefault(User $user, Channel $channel): Response
    {
        if (! $channel->hasMember($user)) {
            return Response::deny('You are not a member of this channel.');
        }

        if ($channel->messages()->count()) {
            return Response::deny('Message request already exist.');
        }

        return Response::allow();
    }
}
