<?php

namespace Appetiser\Chat\Models\Traits;

use Appetiser\Chat\Enums\OnlineStatus;
use Appetiser\Chat\Models\OnlineStatus as OnlineStatusModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\MorphOne;

trait HandlesOnlineStatus
{
    public function onlineStatus(): MorphOne
    {
        return $this->morphOne(OnlineStatusModel::class, 'model');
    }

    public function setOnlineStatusAsActive(): void
    {
        $this->onlineStatus()->updateOrCreate([], [
            'status' => OnlineStatus::ACTIVE,
            'last_active_at' => now(),
        ]);
    }

    public function setOnlineStatusAsAway(): void
    {
        $this->onlineStatus()->updateOrCreate([], [
            'status' => OnlineStatus::AWAY,
        ]);
    }

    public function setOnlineStatusAsDoNotDisturb(): void
    {
        $this->onlineStatus()->updateOrCreate([], [
            'status' => OnlineStatus::DO_NOT_DISTURB,
            'last_active_at' => now(),
        ]);
    }

    public function setOnlineStatusAsInvisible(): void
    {
        $this->onlineStatus()->updateOrCreate([], ['status' => OnlineStatus::INVISIBLE]);
    }

    public function updateLastActiveAt(): void
    {
        if ($this->onlineStatus()->first()) {
            $this->onlineStatus()->update(['last_active_at' => now()]);
        } else {
            $this->setOnlineStatusAsActive();
        }
    }

    public function getRealOnlineStatus(): int
    {
        return data_get($this->onlineStatus()->first(), 'status', OnlineStatus::AWAY);
    }

    /**
     * Get the status and check if last active at is in interval when status is Active.
     */
    public function getOnlineStatus(): int
    {
        $status = $this->getRealOnlineStatus();
        /**
         * When the user was active, let's check if his/her last_active_at is still in our
         * interval range.
         */
        if ($status === OnlineStatus::ACTIVE) {
            if ($lastActiveAt = $this->getLastActiveAt()) {
                if (now()->diffInMinutes(Carbon::parse($lastActiveAt)) > config(
                    'appetiser.chat.last_active_interval'
                )) {
                    return OnlineStatus::AWAY;
                }
            }
        }

        return $status;
    }

    public function getLastActiveAt(): ?Carbon
    {
        return optional($this->onlineStatus()->first())->last_active_at;
    }

    /**
     * Updates the last active at when no online status or the last online status was active or do not disturb.
     */
    public function syncOnlineStatus(): void
    {
        if (is_null($this->onlineStatus()->first()) || in_array(
            $this->getRealOnlineStatus(),
            [OnlineStatus::ACTIVE, OnlineStatus::DO_NOT_DISTURB]
        )) {
            $this->updateLastActiveAt();
        }
    }
}
