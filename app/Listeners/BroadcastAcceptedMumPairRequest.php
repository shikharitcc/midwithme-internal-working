<?php

namespace App\Listeners;

use App\Events\MumPairRequestAccepted;
use App\Models\MumPairRequest;
use App\Notifications\Ably\ChannelNotification;
use App\Notifications\MumPairRequestActionAblyNotification;
use Appetiser\Chat\Enums\ChannelEvent;
use Appetiser\Chat\Models\Member;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Queue\InteractsWithQueue;

class BroadcastAcceptedMumPairRequest implements ShouldQueue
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
    public function handle(MumPairRequestAccepted $event): void
    {
        if (config('app.env') === 'testing') {
            return;
        }

        /** @var MumPairRequest $mumPairRequest */
        $mumPairRequest = $event->mumPairRequest;

        /** @var Collection<Member> $members */
        $members = $mumPairRequest->channel->members;

        $this->notifyAcceptedMumPairRequestMembers($members, $mumPairRequest);

        $this->notifyStudentMidwifeUnacceptedMumPairRequest($mumPairRequest);
    }

    /**
     * @param Collection<Member> $members
     */
    private function notifyAcceptedMumPairRequestMembers(Collection $members, MumPairRequest $mumPairRequest): void
    {
        $members = $members->load(['model']);

        $members->each(function (Member $member) use ($mumPairRequest) {
            /** @var User $user */
            $user = $member->model;

            $user->notify(new MumPairRequestActionAblyNotification($mumPairRequest));

            $user->notify(new ChannelNotification(
                channel: $mumPairRequest->channel,
                eventName: ChannelEvent::PAIR_REQUEST_ACCEPTED
            ));
        });
    }

    private function notifyStudentMidwifeUnacceptedMumPairRequest(MumPairRequest $mumPairRequest): void
    {
        /** @var Collection<MumPairRequest> $unacceptedMumPairRequests */
        $unacceptedMumPairRequests = $mumPairRequest->mum->unacceptedMumPairRequests->load(['studentMidwife.account']);

        $unacceptedMumPairRequests->each(function (MumPairRequest $mumPairRequest) {
            /** @var User $studentMidwifeUser */
            $studentMidwifeUser = $mumPairRequest->studentMidwife->account;
            
            $studentMidwifeUser->notify(new MumPairRequestActionAblyNotification(
                mumPairRequest: $mumPairRequest
            ));

            $studentMidwifeUser->notify(new ChannelNotification(
                channel: $mumPairRequest->channel,
                eventName: ChannelEvent::PAIR_REQUEST_UNACCEPTED
            ));

            $mumPairRequest->autoCancel();
        });
    }
}
