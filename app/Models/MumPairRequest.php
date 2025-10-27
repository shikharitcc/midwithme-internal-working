<?php

namespace App\Models;

use App\Enums\ChatChannelStatusType;
use App\Enums\MumPairRequestStatus;
use App\Models\Scopes\MumPairRequest\AutoCancelledScope;
use App\Models\Scopes\MumPairRequest\DeletedUserScope;
use App\Models\Traits\MumPairRequest\Actions;
use Appetiser\Chat\Models\Channel;
use Illuminate\Database\Eloquent\Attributes\ScopedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @property int $id
 * @property int $channel_id
 * @property int $student_midwife_id
 * @property Channel $channel
 * @property Mum $mum
 * @property StudentMidwife $studentMidwife
 */
#[ScopedBy([DeletedUserScope::class])]
class MumPairRequest extends Model
{
    use Actions;
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'accepted_at' => 'datetime',
        'declined_at' => 'datetime',
        'unpaired_at' => 'datetime',
    ];

    public function channel(): BelongsTo
    {
        return $this->belongsTo(Channel::class, 'channel_id');
    }

    public function mum(): BelongsTo
    {
        return $this->belongsTo(Mum::class, 'mum_id');
    }

    public function studentMidwife(): BelongsTo
    {
        return $this->belongsTo(StudentMidwife::class, 'student_midwife_id');
    }

    public function unpairedBy(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopeWhereIsAccepted(Builder $query): void
    {
        $query->whereNotNull('accepted_at')
            ->whereNull('declined_at')
            ->whereNull('unpaired_at')
            ->whereNull('auto_cancelled_at');
    }

    public function scopeWhereIsPending(Builder $query): void
    {
        $query->whereNull('accepted_at')
            ->whereNull('declined_at')
            ->whereNull('unpaired_at')
            ->whereNull('auto_cancelled_at');
    }

    public function scopeWithoutDeclined(Builder $query): void
    {
        $query->whereNull('declined_at');
    }

    public function scopeWithoutUnpaired(Builder $query): void
    {
        $query->whereNull('unpaired_at');
    }

    public function scopeWithoutAutoCancelled(Builder $query): void
    {
        $query->whereNull('auto_cancelled_at');
    }

    public function scopeOrderByLastActivity(Builder $query, string $direction = 'desc'): void
    {
        $column = Channel::select('last_activity_at')
            ->whereColumn('chat_channels.id', 'mum_pair_requests.channel_id')
            ->limit(1);

        $query->orderBy($column, $direction);
    }

    public function isUnpaired(): bool
    {
        return filled($this->unpaired_at);
    }

    public function isAccepted(): bool
    {
        return filled($this->accepted_at) &&
            ! filled($this->declined_at) &&
            ! filled($this->unpaired_at);
    }

    public function isDeclined(): bool
    {
        return filled($this->declined_at);
    }

    public function isPending(): bool
    {
        return ! $this->accepted_at && ! $this->declined_at;
    }

    public function getFormattedStatusAttribute(): string
    {
        if ($this->isUnpaired()) {
            return MumPairRequestStatus::UNPAIRED;
        }

        if ($this->isDeclined()) {
            return MumPairRequestStatus::DECLINED;
        }

        if ($this->isAccepted()) {
            return MumPairRequestStatus::ACCEPTED;
        }

        return MumPairRequestStatus::PENDING;
    }

    public function getIsPairedAttribute(): bool
    {
        return $this->formatted_status === MumPairRequestStatus::ACCEPTED;
    }

    public function getIsPendingAttribute(): bool
    {
        return $this->formatted_status === MumPairRequestStatus::PENDING;
    }

    public function resetToPending(): void
    {
        if ($this->channel->currentChannelStatus->status === ChatChannelStatusType::DISABLED) {
            $this->channel->setStatusActive();
        }

        $this->update([
            'accepted_at' => null,
            'declined_at' => null,
            'unpaired_at' => null,
            'unpaired_by_type' => null,
            'unpaired_by_id' => null,
            'auto_cancelled_at' => null,
        ]);
    }
}
