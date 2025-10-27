<?php

namespace App\Models\Traits\MumPairRequest;

use App\Enums\MumPairRequestEvent;
use App\Enums\PairRequestStatus;
use App\Events\MumPairRequestAccepted;
use App\Events\MumPairRequestCancelled;
use App\Events\MumPairRequestDeclined;
use App\Events\MumPairRequestUnpaired;
use App\Models\Traits\MumPairRequest\Actions\Unpair;
use App\Notifications\PairRequestAcceptedNotification;
use App\Notifications\PairRequestDeclinedNotification;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Channel;
use App\Models\MumPairRequest;
use Illuminate\Support\Facades\DB;

trait Actions
{
    public function accept(User $acceptedByUser): void
    {
        DB::transaction(function () use ($acceptedByUser) {
            /** @var MumPairRequest $mumPairRequest */
            $mumPairRequest = $this;

            /** @var User $studentMidwifeUser */
            $studentMidwifeUser = $mumPairRequest->studentMidwife->account;

            /** @var User $mumUser */
            $mumUser = $mumPairRequest->mum->account;

            $dateNow = now();
            $mumPairRequest->update([
                'accepted_at' => $dateNow, 
                'status' => PairRequestStatus::PAIRED,
                'last_status_at' => $dateNow,
            ]);

            event(new MumPairRequestAccepted(
                mumPairRequest: $mumPairRequest,
                acceptedByUser: $acceptedByUser
            ));

            $mumUser->sendNotification(
                notificationInstance: new PairRequestAcceptedNotification($mumPairRequest, $acceptedByUser),
                notificationClass: PairRequestAcceptedNotification::class
            );

            $studentMidwifeUser->broadcastPairRequestToUserChannel(
                mumPairRequest: $mumPairRequest,
                event: MumPairRequestEvent::ACCEPTED
            );
        });
    }

    public function decline(User $declinedByUser): void
    {
        DB::transaction(function () use ($declinedByUser) {
            $dateNow = now();
            $this->update([
                'declined_at' => $dateNow, 
                'status' => PairRequestStatus::REJECTED, 
                'last_status_at' => $dateNow
            ]);

            /** @var Channel $channel */
            $channel = $this->channel;

            $channel->setStatusDisabled();

            event(new MumPairRequestDeclined(
                mumPairRequest: $this,
                declinedByUser: $declinedByUser
            ));

            /** @var User $mumUser */
            $mumUser = $this->mum->account;

            $mumUser->sendNotification(
                notificationInstance: new PairRequestDeclinedNotification($this, $declinedByUser),
                notificationClass: PairRequestDeclinedNotification::class
            );
        });
    }

    public function unpair(User $unpairedByUser): void
    {
        DB::transaction(function () use ($unpairedByUser) {
            /** @var User $studentMidwifeUser */
            $studentMidwifeUser = $this->studentMidwife->account;

            $dateNow = now();
            $this->update([
                'unpaired_at' => $dateNow,
                'unpaired_by_id' => $unpairedByUser->accountable_id,
                'unpaired_by_type' => $unpairedByUser->accountable_type,
                'status' => PairRequestStatus::UNPAIRED,
                'last_status_at' => $dateNow
            ]);

            event(new MumPairRequestUnpaired(
                mumPairRequest: $this,
                unpairedByUser: $unpairedByUser
            ));

            Unpair::init()
                ->sendNotification(
                    mumPairRequest: $this,
                    unpairedByUser: $unpairedByUser
                );

            $studentMidwifeUser->broadcastPairRequestToUserChannel($this, MumPairRequestEvent::UNPAIRED);
        });
    }

    public function cancel(User $cancelledByUser): void
    {
        DB::transaction(function () use ($cancelledByUser) {
            $channel = $this->channel;

            $this->delete();

            event(new MumPairRequestCancelled(
                channel: $channel,
                cancelledByUser: $cancelledByUser
            ));
        });
    }

    public function autoCancel(): void
    {
        DB::transaction(function () {
            $dateNow = now();
            $this->update([
                'auto_cancelled_at' => $dateNow,
                'status' => PairRequestStatus::CANCELLED,
                'last_status_at' => $dateNow
            ]);
        });
    }
}
