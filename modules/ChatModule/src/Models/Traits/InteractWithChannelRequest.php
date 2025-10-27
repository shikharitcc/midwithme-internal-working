<?php

namespace Appetiser\Chat\Models\Traits;

use Appetiser\Chat\Models\ChannelRequest;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait InteractWithChannelRequest
{
    public function channelRequest(): HasMany
    {
        return $this->hasMany(ChannelRequest::class, 'channel_id');
    }

    public function findPendingChatRequestQuery(): HasMany
    {
        return $this->channelRequest()->whereIsPending();
    }

    public function acceptChatRequest(): void
    {
        $this->findPendingChatRequestQuery()
            ->update(['accepted_at' => now()]);

        $this->updateLastActivity();
    }

    public function resetChannelRequest(): void
    {
        $this->channelRequest()->update([
            'accepted_at' => null,
        ]);
    }
}
