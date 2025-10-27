<?php

namespace Appetiser\Notification\Models;

use App\Models\MumChecklist;
use App\Models\MumPairRequest;
use Appetiser\Auth\Models\User;
use App\Models\Traits\CanBeHidden;
use Appetiser\Auth\Models\Interfaces\Notifiable;
use Appetiser\Chat\Models\Message;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Notifications\DatabaseNotification;
use Staudenmeir\EloquentJsonRelations\HasJsonRelationships;

/**
 * @property User $notifiable
 */
class Notification extends DatabaseNotification
{
    use HasJsonRelationships;
    use CanBeHidden;

    protected $guarded = [];

    protected $casts = [
        'data' => 'json',
    ];

    public function actor(): MorphTo
    {
        return $this->morphTo('actor', 'data->actor_type', 'data->actor_id');
    }

    public function subject(): MorphTo
    {
        return $this->morphTo('subject', 'data->subject_type', 'data->subject_id');
    }

    public function scopeFor(Builder $query, Notifiable $notifiable): Builder
    {
        return $query->where('notifiable_type', $notifiable->getMorphClass())
            ->where('notifiable_id', $notifiable->getKey());
    }

    public function scopeRead(Builder $query, bool $read = false): Builder
    {
        return $query->when(
            $read,
            fn ($query) => $query->whereNotNull('read_at'),
            fn ($query) => $query->whereNull('read_at')
        );
    }

    public function scopeToday(Builder $query, bool $today): Builder
    {
        return $query->when(
            $today,
            fn ($query) => $query->whereDate('created_at', today())
        );
    }

    public function scopeDateBetween(Builder $query, string $start, string $end): Builder
    {
        return $query->whereDate('created_at', '>=', $start)->whereDate('created_at', '<=', $end);
    }

    public function scopeThisWeek(Builder $query, bool $thisWeek): Builder
    {
        return $query->when(
            $thisWeek,
            fn (Builder $query) => $query->dateBetween(
                now()->startOfWeek(),
                now()->endOfWeek(),
            )
        );
    }

    public function scopeWhereHasActor(Builder $query): Builder
    {
        $actorMorphClasses = [
            (new User)->getMorphClass(),
        ];

        return $query->whereHasMorph('actor', $actorMorphClasses);
    }

    public function scopeWhereHasSubject(Builder $query): Builder
    {
        $subjectMorphClasses = [
            (new MumChecklist)->getMorphClass(),
            (new Message)->getMorphClass(),
            (new MumPairRequest)->getMorphClass(),
            (new User)->getMorphClass(),
        ];

        return $query->whereHasMorph('subject', $subjectMorphClasses);
    }

    public function getButtonTextAttribute(): ?string
    {
        if (! isset($this->data['subject_type']) && ! isset($this->data['button_text'])) {
            return null;
        }

        if (
            $this->relationLoaded('subject') &&
            $this->data['subject_type'] === (new MumPairRequest)->getMorphClass() &&
            $this->data['message'] === 'Requested to pair with you' &&
            ! $this->subject?->is_pending
        ) {
            return 'Chat';
        }

        return $this->data['button_text'];
    }
}
