<?php

namespace Appetiser\Chat\Models;

use App\Enums\ChannelRequestStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChannelRequest extends Model
{
    protected $table = 'chat_channel_request';

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = [
        'channel_id',
        'sender_id',
        'recipient_id',
        'accepted_at',
    ];

    protected $casts = [
        'accepted_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function channel(): BelongsTo
    {
        return $this->belongsTo(Channel::class, 'channel_id');
    }

    public function sender(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'sender_id');
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'recipient_id');
    }

    public function scopeWhereIsSender(Builder $query, Model $user): void
    {
        $memberModel = new Member;

        $query->where('sender_id', function ($query) use ($user, $memberModel) {
            $query->select('id')
                ->from($memberModel->getTable())
                ->whereColumn(
                    $this->qualifyColumn('channel_id'),
                    $memberModel->qualifyColumn('channel_id')
                )
                ->where('model_type', $user->getMorphClass())
                ->where('model_id', $user->getKey());
        });
    }

    public function scopeWhereIsRecipient(Builder $query, Model $user): void
    {
        $memberModel = new Member;

        $query->where('recipient_id', function ($query) use ($user, $memberModel) {
            $query->select('id')
                ->from($memberModel->getTable())
                ->whereColumn(
                    $this->qualifyColumn('channel_id'),
                    $memberModel->qualifyColumn('channel_id')
                )
                ->where('model_type', $user->getMorphClass())
                ->where('model_id', $user->getKey());
        });
    }

    public function scopeWhereIsAccepted(Builder $query): void
    {
        $query->whereNotNull('accepted_at');
    }

    public function scopeWhereIsPending(Builder $query): void
    {
        $query->whereNull('accepted_at');
    }

    public function isPending(): bool
    {
        return ! $this->accepted_at;
    }

    public function getFormattedStatusAttribute(): string
    {
        return $this->isPending() ? ChannelRequestStatus::PENDING : ChannelRequestStatus::ACCEPTED;
    }
}
