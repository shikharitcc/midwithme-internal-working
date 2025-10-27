<?php

namespace Appetiser\Chat\Events;

use Appetiser\Chat\Models\Member;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class LastReadUpdated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Member $readByMember)
    {
        //
    }
}
