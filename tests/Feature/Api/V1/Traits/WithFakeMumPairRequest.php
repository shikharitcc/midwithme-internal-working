<?php

namespace Tests\Feature\Api\V1\Traits;

use App\Actions\User\Mum\MumPairRequest\CreatePairRequest;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Channel;

trait WithFakeMumPairRequest
{
    use WithFakeChatChannel;

    public function createMumPairRequest(User $mumUser, User $studentMidwifeUser, ?Channel $channel = null)
    {
        if (! $channel) {
            $channel = $this->createChannel($mumUser, $studentMidwifeUser, true);
        }

        return (new CreatePairRequest)->execute($mumUser, $channel);
    }
}
