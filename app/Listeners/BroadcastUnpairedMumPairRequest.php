<?php

namespace App\Listeners;

use App\Events\MumPairRequestUnpaired;
use App\Models\MumPairRequest;
use App\Notifications\Ably\ChannelNotification;
use App\Notifications\MumPairRequestActionAblyNotification;
use Appetiser\Chat\Enums\ChannelEvent;
use Appetiser\Chat\Models\Member;
use Appetiser\Auth\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Queue\InteractsWithQueue;

class BroadcastUnpairedMumPairRequest implements ShouldQueue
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
    public function handle(MumPairRequestUnpaired $event): void
    {
        if (config('app.env') === 'testing') {
            return;
        }

        /** @var MumPairRequest $mumPairRequest */
        $mumPairRequest = $event->mumPairRequest;

        /** @var Collection<Member> $members */
        $members = $mumPairRequest->channel->members;

        $this->notifyMumPairRequestMembers($members, $mumPairRequest);
        $this->notifyPastMumPairRequestsToEnable($mumPairRequest);
    }

    /**
     * @param Collection<Member> $members
     */
    private function notifyMumPairRequestMembers(Collection $members, MumPairRequest $mumPairRequest): void
    {
        $members = $members->load(['model']);

        $members->each(function (Member $member) use ($mumPairRequest) {
            /** @var User $user */
            $user = $member->model;

            $user->notify(new MumPairRequestActionAblyNotification($mumPairRequest));

            $user->notify(new ChannelNotification(
                channel: $mumPairRequest->channel,
                eventName: ChannelEvent::PAIR_REQUEST_UNPAIRED
            ));
        });
    }

    private function notifyPastMumPairRequestsToEnable(MumPairRequest $mumPairRequest): void
    {
        $autoCancelledPairRequests = $mumPairRequest->mum
            ->withAutoCancelledMumPairRequests()
            ->select("channel_id", "mum_id", "student_midwife_id")
            ->with("mum.account", "studentMidwife.account")
            ->distinct()
            ->get();

        $autoCancelledPairRequests->each(function (MumPairRequest $mumPairRequest) {
            /** @var User $studentMidwifeUser */
            $studentMidwifeUser = $mumPairRequest->studentMidwife->account;

            /** @var User $mumUser */
            $mumUser = $mumPairRequest->mum->account;
            
            $studentMidwifeUser->notify(new MumPairRequestActionAblyNotification(
                mumPairRequest: $mumPairRequest
            ));

            $studentMidwifeUser->notify(new ChannelNotification(
                channel: $mumPairRequest->channel,
                eventName: ChannelEvent::MESSAGE_ENABLED
            ));

            $mumUser->notify(new MumPairRequestActionAblyNotification(
                mumPairRequest: $mumPairRequest
            ));

            $mumUser->notify(new ChannelNotification(
                channel: $mumPairRequest->channel,
                eventName: ChannelEvent::MESSAGE_ENABLED
            ));
        });
    }
}
