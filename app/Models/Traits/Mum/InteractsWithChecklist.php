<?php

namespace App\Models\Traits\Mum;

use App\Events\ChecklistShared;
use App\Models\Mum;
use App\Models\MumChecklist;
use App\Models\MumPairRequest;
use App\Notifications\ChecklistUpdatedNotification;
use Appetiser\Auth\Models\User;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

trait InteractsWithChecklist
{
    public function mumChecklists(): HasMany
    {
        return $this->hasMany(MumChecklist::class, 'mum_id');
    }

    public function updateChecklist(MumChecklist $mumChecklist, bool $isDone): void
    {
        /** @var Mum $mum */
        $mum = $this;

        DB::transaction(function () use ($mum, $isDone, $mumChecklist) {
            $doneAt = null;
            if ($isDone) {
                $doneAt = now();
            }

            $mumChecklist->update([
                'done_at' => $doneAt,
            ]);

            if ($mum->is_checklist_shared && $mum->mumPairRequest && $mum->mumPairRequest->isAccepted()) {
                /** @var User $studentMidwifeUser */
                $studentMidwifeUser = $mum->mumPairRequest->studentMidwife->account;

                $studentMidwifeUser->sendNotification(
                    notificationInstance: new ChecklistUpdatedNotification($mumChecklist, $mum->mumPairRequest),
                    notificationClass: ChecklistUpdatedNotification::class
                );
            }
        });
    }

    public function shareChecklist(bool $isShared): void
    {
        /** @var Mum $mum */
        $mum = $this;

        /** @var MumPairRequest $mumPairRequest */
        $mumPairRequest = $mum->mumPairRequest;

        DB::transaction(function () use ($mum, $mumPairRequest, $isShared) {
            $mum->update([
                'is_checklist_shared' => $isShared,
            ]);

            if ($mumPairRequest && $mumPairRequest->isAccepted()) {
                event(new ChecklistShared($mum->mumPairRequest));
            }
        });
    }
}
