<?php

namespace App\Models\Traits\Mum;

use App\Enums\PairRequestStatus;
use App\Models\Mum;
use App\Models\MumPairRequest;
use App\Models\StudentMidwife;
use Appetiser\Chat\Models\Channel;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

trait HasMumPairRequest
{
    public function mumPairRequest(): HasOne
    {
        return $this->hasOne(MumPairRequest::class)
            ->withoutDeclined()
            ->withoutUnpaired()
            ->withoutAutoCancelled()
            ->orderByRaw('accepted_at IS NULL, accepted_at DESC')
            ->orderBy('created_at', 'DESC');
    }

    public function mumPairRequests(): HasMany
    {
        return $this->hasMany(MumPairRequest::class)
            ->withoutDeclined()
            ->withoutAutoCancelled()
            ->withoutUnpaired();
    }

    public function withAutoCancelledMumPairRequests(): HasMany
    {
        return $this->hasMany(MumPairRequest::class)
            ->withoutDeclined()
            ->withoutUnpaired()
            ->whereNotNull('auto_cancelled_at');
    }

    public function acceptedMumPairRequest(): HasOne
    {
        return $this->hasOne(MumPairRequest::class)
            ->withoutDeclined()
            ->withoutUnpaired()
            ->whereIsAccepted()
            ->withoutAutoCancelled()
            ->orderByRaw('accepted_at IS NULL, accepted_at DESC')
            ->orderBy('created_at', 'ASC');
    }

    public function hasAcceptedPairRequest(): bool
    {
        return $this->mumPairRequests()
            ->whereIsAccepted()
            ->exists();
    }

    public function unacceptedMumPairRequests(): HasMany
    {
        return $this->mumPairRequests()
            ->whereIsPending();
    }


    public function createPairRequest(Channel $channel, StudentMidwife $studentMidwife): MumPairRequest
    {
        return $this->mumPairRequest()
            ->updateOrCreate([
                'channel_id' => $channel->id,
                'student_midwife_id' => $studentMidwife->id,
                'status' => PairRequestStatus::WAITING,
                'last_status_at' => now(),
            ]);
    }
}
