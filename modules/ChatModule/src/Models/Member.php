<?php

namespace Appetiser\Chat\Models;

use Appetiser\Chat\Enums\MemberRole;
use Appetiser\Chat\Facades\Chat;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\SchemalessAttributes\Casts\SchemalessAttributes;
use Staudenmeir\EloquentEagerLimit\HasEagerLimit;
use Staudenmeir\EloquentJsonRelations\HasJsonRelationships;
use Appetiser\Auth\Models\User;

/**
 * @property User $model
 */
class Member extends Model
{
    use HasEagerLimit;
    use HasJsonRelationships {
        HasJsonRelationships::newHasOne insteadof HasEagerLimit;
        HasJsonRelationships::newHasOneThrough insteadof HasEagerLimit;
        HasJsonRelationships::newMorphOne insteadof HasEagerLimit;
        HasJsonRelationships::newHasMany insteadof HasEagerLimit;
        HasJsonRelationships::newHasManyThrough insteadof HasEagerLimit;
        HasJsonRelationships::newMorphMany insteadof HasEagerLimit;
    }
    use SoftDeletes;

    protected $table = 'chat_members';

    protected $with = ['model'];

    public $casts = [
        'last_read_at' => 'datetime',
        'meta' => SchemalessAttributes::class,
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

    public function roleSetBy(): BelongsTo
    {
        return $this->belongsTo(Chat::userModelClass(), 'meta->role_set_by');
    }

    public function model(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopeWithoutUser(Builder $query, Model $user): Builder
    {
        $query->where(function ($query) use ($user) {
            $query->where('model_type', '!=', $user->getMorphClass());
            $query->orWhere('model_id', '!=', $user->getKey());
        });

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */
    public function scopeWithMetaAttributes(): Builder
    {
        return $this->meta->modelScope();
    }

    /*
    |--------------------------------------------------------------------------
    | Helpers
    |--------------------------------------------------------------------------
    */

    public function setAsAdmin(): void
    {
        $this->meta->set('role', MemberRole::ADMIN);
        $this->meta->set('role_updated_at', now());
        $this->meta->set('role_set_by', auth()->user()->getKey());
        $this->save();
    }

    public function setAsMember(): void
    {
        $this->meta->set('role', MemberRole::MEMBER);
        $this->meta->set('role_updated_at', now());
        $this->meta->set('role_set_by', auth()->user()?->getKey());
        $this->save();
    }
}
