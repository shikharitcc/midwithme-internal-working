<?php

namespace App\Models\Traits\MumPairRequest\Actions;

use App\Models\MumPairRequest;
use App\Notifications\PairRequestUnpairedNotification;
use Appetiser\Auth\Models\User;

class Unpair
{
    public static function init(): static
    {
        return new static;
    }

    public function sendNotification(MumPairRequest $mumPairRequest, User $unpairedByUser): void
    {
        $this->unpairByStudentMidwifeSendNotificationToMum($mumPairRequest, $unpairedByUser);
        $this->unpairByMumSendNotificationToStudentMidwife($mumPairRequest, $unpairedByUser);
    }

    private function unpairByStudentMidwifeSendNotificationToMum(MumPairRequest $mumPairRequest, User $unpairedByUser): void
    {
        /** @var User $mumUser */
        $mumUser = $mumPairRequest->mum->account;

        if ($unpairedByUser->accountable_id === $mumPairRequest->student_midwife_id) {
            $mumUser->sendNotification(
                notificationInstance: new PairRequestUnpairedNotification($mumPairRequest, $unpairedByUser),
                notificationClass: PairRequestUnpairedNotification::class
            );
        }
    }

    private function unpairByMumSendNotificationToStudentMidwife(MumPairRequest $mumPairRequest, User $unpairedByUser): void
    {
        /** @var User $studentMidwifeUser */
        $studentMidwifeUser = $mumPairRequest->studentMidwife->account;

        if ($unpairedByUser->accountable_id === $mumPairRequest->mum_id) {
            $studentMidwifeUser->sendNotification(
                notificationInstance: new PairRequestUnpairedNotification($mumPairRequest, $unpairedByUser),
                notificationClass: PairRequestUnpairedNotification::class
            );
        }
    }
}
