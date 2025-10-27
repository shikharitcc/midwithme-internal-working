<?php

namespace App\Models\Traits\StudentMidwife;

use App\Models\MumPairRequest;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait HasMumPairRequests
{
    public function mumPairRequests(): HasMany
    {
        return $this->hasMany(MumPairRequest::class)
            ->withoutDeclined()
            ->withoutUnpaired();
    }

    public function acceptedMumPairRequests(): HasMany
    {
        return $this->hasMany(MumPairRequest::class)
            ->withoutDeclined()
            ->withoutUnpaired()
            ->whereIsAccepted()
            ->latest();
    }
}
