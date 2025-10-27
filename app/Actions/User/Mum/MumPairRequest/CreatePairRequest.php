<?php

namespace App\Actions\User\Mum\MumPairRequest;

use App\Events\PairRequestSent;
use App\Models\Mum;
use App\Models\MumPairRequest;
use App\Models\StudentMidwife;
use App\Notifications\PairRequestSentNotification;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Channel;
use Illuminate\Support\Facades\DB;

class CreatePairRequest
{
    public function execute(User $mumUser, Channel $channel): MumPairRequest
    {
        return DB::transaction(function () use ($channel, $mumUser) {
            /** @var Mum $mum */
            $mum = $mumUser->accountable;

            /** @var User $studentMidwifeUser */
            $studentMidwifeUser = $channel->getPrivateChannelMember()->model;
            /** @var StudentMidwife $studentMidwife */
            $studentMidwife = $studentMidwifeUser->accountable;

            $mumPairRequest = $mum->createPairRequest($channel, $studentMidwife);

            event(new PairRequestSent($mumPairRequest));

            $studentMidwifeUser->sendNotification(
                notificationInstance: new PairRequestSentNotification($mumPairRequest, $mumUser),
                notificationClass: PairRequestSentNotification::class
            );

            return $mumPairRequest;
        });
    }
}
