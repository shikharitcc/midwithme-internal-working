<?php

namespace Appetiser\Auth\Models\Traits;

use App\Events\PairRequestUpdated;
use App\Models\MumPairRequest;

trait PairRequestBroadcaster
{
    public function broadcastPairRequestToUserChannel(MumPairRequest $mumPairRequest, string $event): void
    {
        event(new PairRequestUpdated($this, $mumPairRequest, $event));
    }
}
