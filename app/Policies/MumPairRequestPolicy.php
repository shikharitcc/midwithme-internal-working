<?php

namespace App\Policies;

use App\Models\MumPairRequest;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\ChannelRequest;
use Appetiser\Chat\Models\ChannelStatus;
use Illuminate\Auth\Access\Response;

class MumPairRequestPolicy
{
    public function create(User $user, Channel $channel): Response
    {
        /** @var User $member */
        $member = $channel->getPrivateChannelMember()->model;

        /** @var ChannelRequest $channelRequest */
        $channelRequest = $channel->channelRequest->first();

        /** @var ChannelStatus $channelStatus */
        $channelStatus = $channel->currentChannelStatus;

        if (! $channel->isMemberAnAdmin($user)) {
            return Response::deny('You are not a member of this channel.');
        }

        if (! $member->isStudentMidwife()) {
            return Response::deny('The other member of this channel is not a student midwife.');
        }

        if ($user->accountable->checkIfMumIsPairedButNotToCurrentChatChannel($channel)) {
            return Response::deny('You are already paired with other student midwife.');
        }

        if ($channel->mumPairRequest && ! $channel->mumPairRequest->isDeclined() && ! $channel->mumPairRequest->isUnpaired()) {
            return Response::deny('Pair request on this channel already exist.');
        }

        if ($channelRequest->isPending()) {
            return Response::deny('Chat request has not been accepted yet.');
        }

        if ($channelStatus->isDisabled()) {
            return Response::deny('This chat is disabled.');
        }

        return Response::allow();
    }

    public function cancel(User $user, MumPairRequest $mumPairRequest): Response
    {
        if ($mumPairRequest->mum_id !== $user->accountable_id) {
            return Response::deny('You do not own this pair request.');
        }

        if ($mumPairRequest->isDeclined()) {
            return Response::deny('Pair request has already been declined.');
        }

        if ($mumPairRequest->isUnpaired()) {
            return Response::deny('Pair request has already been unpaired.');
        }

        if ($mumPairRequest->isAccepted()) {
            return Response::deny('Pair request has already been accepted.');
        }

        return Response::allow();
    }

    public function accept(User $user, MumPairRequest $mumPairRequest): Response
    {
        if ($mumPairRequest->student_midwife_id !== $user->accountable_id) {
            return Response::deny('You do not own this pair request.');
        }

        if ($mumPairRequest->isDeclined()) {
            return Response::deny('Pair request has already been declined.');
        }

        if ($mumPairRequest->isUnpaired()) {
            return Response::deny('Pair request has already been unpaired.');
        }

        if ($mumPairRequest->isAccepted()) {
            return Response::deny('Pair request has already been accepted.');
        }

        if ($mumPairRequest->mum->hasAcceptedPairRequest()) {
            return Response::deny('Mum is already paired with another student midwife. You are not allowed to accept this pair request.');
        }

        return Response::allow();
    }

    public function decline(User $user, MumPairRequest $mumPairRequest): Response
    {
        if ($mumPairRequest->student_midwife_id !== $user->accountable_id) {
            return Response::deny('You do not own this pair request.');
        }

        if ($mumPairRequest->isDeclined()) {
            return Response::deny('Pair request has already been declined.');
        }

        if ($mumPairRequest->isUnpaired()) {
            return Response::deny('Pair request has already been unpaired.');
        }

        if ($mumPairRequest->isAccepted()) {
            return Response::deny('Pair request has already been accepted.');
        }

        if ($mumPairRequest->mum->hasAcceptedPairRequest()) {
            return Response::deny('Mum is already paired with another student midwife. You are not allowed to decline this pair request.');
        }

        return Response::allow();
    }

    public function unpairByStudentMidwife(User $user, MumPairRequest $mumPairRequest): Response
    {
        if ($mumPairRequest->student_midwife_id !== $user->accountable_id) {
            return Response::deny('You do not own this pair request.');
        }

        if ($mumPairRequest->isPending()) {
            return Response::deny('Pair request has not been accepted yet.');
        }

        if ($mumPairRequest->isDeclined()) {
            return Response::deny('Pair request has already been declined.');
        }

        if ($mumPairRequest->isUnpaired()) {
            return Response::deny('Pair request has already been unpaired.');
        }

        return Response::allow();
    }

    public function unpairByMum(User $user, MumPairRequest $mumPairRequest): Response
    {
        if ($mumPairRequest->mum_id !== $user->accountable_id) {
            return Response::deny('You do not own this pair request.');
        }

        if ($mumPairRequest->isPending()) {
            return Response::deny('Pair request has not been accepted yet.');
        }

        if ($mumPairRequest->isDeclined()) {
            return Response::deny('Pair request has already been declined.');
        }

        if ($mumPairRequest->isUnpaired()) {
            return Response::deny('Pair request has already been unpaired.');
        }

        return Response::allow();
    }
}
