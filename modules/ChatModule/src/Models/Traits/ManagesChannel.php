<?php

namespace Appetiser\Chat\Models\Traits;

use Appetiser\Chat\Events\LastReadUpdated;
use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\Member;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Staudenmeir\EloquentHasManyDeep\HasManyDeep;
use Staudenmeir\EloquentHasManyDeep\HasRelationships;

trait ManagesChannel
{
    use HasRelationships;

    public function getClientIdentifier(): string
    {
        return (string) $this->getKey();
    }

    public function routeNotificationForUserAblyChannel($notification): string
    {
        return 'users.'.$this->getKey().'.channels';
    }

    /**
     * Returns an instance of channel, false if no channel is found.
     */
    public function hasDirectChatWith(Model $user): Channel|bool
    {
        if ($channel = Channel::hasDirectChatBetween($this, $user)->first()) {
            return $channel;
        }

        return false;
    }

    public function channelMemberDetails(): MorphMany
    {
        return $this->morphMany(Member::class, 'model');
    }

    public function channels(): HasManyDeep
    {
        return $this->hasManyDeepFromRelations($this->channelMemberDetails(), (new Member)->channel());
    }

    public function updateLastReadAtForChannel(Channel $channel): int
    {
        $member = $channel->members()
            ->where('model_type', $this->getMorphClass())
            ->where('model_id', $this->getKey());

        $updatedMember = $member->update(['last_read_at' => now()]);

        event(new LastReadUpdated(
            readByMember: $member->first()
        ));

        return $updatedMember;
    }

    public function getLastReadAtForChannel(Channel $channel): ?string
    {
        return optional(
            $channel->members()
                ->select('last_read_at')
                ->where('model_type', $this->getMorphClass())
                ->where('model_id', $this->getKey())
                ->first()
        )->last_read_at;
    }

    public function getUnreadCountForChannel(Channel $channel): int
    {
        return $channel->messages()
            ->onlyUnreadMessageFor($this)
            ->count();
    }

    /**
     * Mute a channel for current user.
     */
    public function muteChannel(Channel $channel): int
    {
        return $channel->members()
            ->where('model_type', $this->getMorphClass())
            ->where('model_id', $this->getKey())
            ->update(['muted_at' => now()]);
    }

    /**
     * Un mute a channel for current user.
     */
    public function unmuteChannel(Channel $channel): int
    {
        return $channel->members()
            ->where('model_type', $this->getMorphClass())
            ->where('model_id', $this->getKey())
            ->update(['muted_at' => null]);
    }

    /**
     * Mark the deleted date of conversation for current user.
     */
    public function deleteConversationFor(Channel $channel): int
    {
        return $channel->members()
            ->where('model_type', $this->getMorphClass())
            ->where('model_id', $this->getKey())
            ->update(['conversation_deleted_at' => now()]);
    }

    public function getMemberDetailForChannel(Channel $channel): ?Member
    {
        /** @noinspection PhpIncompatibleReturnTypeInspection */
        return $this->channelMemberDetails()
            ->where('channel_id', $channel->getKey())
            ->first();
    }

    public function canRequestChannel(): bool
    {
        $recentRequestCount = Channel::query()
            ->join('chat_channel_request', 'chat_channel_request.channel_id', '=', 'chat_channels.id')
            ->join('chat_members', function ($join) {
                $join->on('chat_channels.id', '=', 'chat_members.channel_id')
                    ->where('chat_members.model_type', $this->getMorphClass())
                    ->where('chat_members.model_id', $this->getKey());
            })
            ->where('chat_channels.created_at', '>=', now()->subDays(7))
            ->get()
            ->count();

        return $recentRequestCount < 3;
    }
}
