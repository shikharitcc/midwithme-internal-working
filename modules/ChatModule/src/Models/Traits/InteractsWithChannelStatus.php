<?php

namespace Appetiser\Chat\Models\Traits;

use App\Enums\ChatChannelStatusType;
use Appetiser\Chat\Models\ChannelStatus;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

trait InteractsWithChannelStatus
{
    public function channelStatuses(): HasMany
    {
        return $this->hasMany(ChannelStatus::class);
    }

    public function currentChannelStatus(): HasOne
    {
        return $this->hasOne(ChannelStatus::class)->latestOfMany();
    }

    public function setStatusActive(): void
    {
        $this->channelStatuses()
            ->create([
                'status' => ChatChannelStatusType::ACTIVE,
            ]);
    }

    public function setStatusDisabled(): void
    {
        $this->channelStatuses()
            ->create([
                'status' => ChatChannelStatusType::DISABLED,
            ]);
    }
}
