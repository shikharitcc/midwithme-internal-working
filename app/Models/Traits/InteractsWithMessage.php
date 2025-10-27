<?php

namespace App\Models\Traits;

use Appetiser\Chat\Models\Channel;
use Appetiser\Chat\Models\Member;
use Appetiser\Chat\Models\Message;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Staudenmeir\EloquentHasManyDeep\HasOneDeep;

trait InteractsWithMessage
{
    public function lastSentMessage(): HasOneThrough
    {
        return $this->hasOneThrough(Message::class, Member::class, 'model_id', 'sender_id', 'id', 'id')
            ->leftJoin('chat_members AS chat_member_sender', 'chat_member_sender.id', 'chat_messages.sender_id')
            ->leftJoin('users AS user_sender', 'user_sender.id', 'chat_member_sender.model_id')
            ->where('user_sender.is_dummy', false)
            ->where('chat_members.model_type', 'user')
            ->where('is_only_shown_to_recipient', false)
            ->latest();
    }

    public function scopeWithLastReceivedMessageAt(Builder $query): void
    {
        $query->addSelect([
            'last_received_message_at' => Message::select('chat_messages.created_at')
                ->leftJoin('chat_members AS chat_member_sender', 'chat_member_sender.id', 'chat_messages.sender_id')
                ->leftJoin('users AS user_sender', 'user_sender.id', 'chat_member_sender.model_id')
                ->where('user_sender.is_dummy', false)
                ->whereColumn('chat_member_sender.model_id', '!=', 'users.id')
                ->whereHas('channel.members', function ($query) {
                    $query->whereColumn('model_id', 'users.id');
                })
                ->where('is_only_shown_to_sender', false)
                ->latest()
                ->limit(1),
        ]);
    }

    public function lastReceivedMessage(): HasOneDeep
    {
        return $this->hasOneDeep(Message::class, [Member::class, Channel::class], ['model_id', 'id'], ['id', 'channel_id'])
            ->leftJoin('chat_members AS chat_member_sender', 'chat_member_sender.id', 'chat_messages.sender_id')
            ->leftJoin('users AS user_sender', 'user_sender.id', 'chat_member_sender.model_id')
            ->where('user_sender.is_dummy', false)
            ->whereColumn('sender_id', '!=', 'chat_members.id')
            ->where('is_only_shown_to_sender', false)
            ->latest();
    }
}
