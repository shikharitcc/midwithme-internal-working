<?php

namespace Appetiser\Blocking\Models\Traits;

use Appetiser\Auth\Models\User;
use Appetiser\Blocking\Models\Blocked;
use Appetiser\Blocking\Models\Interfaces\Blockable;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait CanBeBlocked
{
    public function isTwoWayBlocking(): bool
    {
        return self::class === User::class;
    }

    public function blockableThroughRelations(): array
    {
        return [];
    }

    public function blockers(): MorphMany
    {
        return $this->morphMany(Blocked::class, 'blocked');
    }

    public function blocking(): MorphMany
    {
        return $this->morphMany(Blocked::class, 'blocker');
    }

    public function blockFor(Model $model): void
    {
        $this->blockers()
            ->firstOrCreate(
                [
                    'blocker_type' => $model->getMorphClass(),
                    'blocker_id' => $model->getKey(),
                ]
            );
    }

    public function unblockFor(Model $model): void
    {
        $this->blockers()
            ->where('blocker_type', $model->getMorphClass())
            ->where('blocker_id', $model->getKey())
            ->delete();
    }

    public function scopeWhereNotBlockedFor(Builder $query, Model $model): void
    {
        $query->whereBlockedFor($model, true);
    }

    public function scopeWhereNotBlockedForCurrentUser(Builder $query): void
    {
        if (auth()->guest()) {
            return;
        }

        $query->whereNotBlockedFor(auth()->user());
    }

    /**
     * @throws \Exception
     */
    public function scopeWhereBlockedFor(Builder $query, Model $model, bool $not = false): void
    {
        $query->whereHas(
            'blockers',
            fn ($query) => $query->where('blocker_type', $model->getMorphClass())
                ->where('blocker_id', $model->getKey()),
            $not ? '<' : '>=',
        );

        if ($this->isTwoWayBlocking()) {
            $query->has(
                'blocking',
                $not ? '<' : '>=',
                1,
                $not ? 'and' : 'or',
                fn ($query) => $query->where('blocked_type', $model->getMorphClass())
                    ->where('blocked_id', $model->getKey()),
            );
        }

        if ($this->blockableThroughRelations()) {
            foreach ($this->blockableThroughRelations() as $relation) {
                $relatedModel = $this->$relation()->getRelated();

                if (! ($relatedModel instanceof Blockable)) {
                    throw new Exception('Related model must implement Blockable interface');
                }

                $query->has(
                    $relation,
                    $not ? '<' : '>=',
                    1,
                    $not ? 'and' : 'or',
                    fn (Builder $query) => $query->whereBlockedFor(auth()->user(), ! $not)
                );

                if ($relatedModel->isTwoWayBlocking()) {
                    $query->has(
                        $relation,
                        $not ? '<' : '>=',
                        1,
                        $not ? 'and' : 'or',
                        fn (Builder $query) => $query->whereHas(
                            'blocking',
                            fn (Builder $builder) => $builder->where('blocked_type', $model->getMorphClass())
                                ->where('blocked_id', $model->getKey())
                        )
                    );
                }
            }
        }
    }

    public function scopeAppendBlockedAttributeFor(Builder $query, Model $model): void
    {
        $query->addSelect(
            [
                'blocked' => $this->queryBlockedFor(
                    $model,
                    fn (Builder $query) => $query->selectRaw('1')
                        ->whereColumn(
                            $this->qualifyColumn('id'),
                            $query->qualifyColumn('blocked_id')
                        )
                        ->limit(1)
                ),
            ]
        )
            ->withCasts(['blocked' => 'boolean']);
    }

    /**
     * A helper to load blocked attribute when an instance is already available
     */
    public function loadBlockedAttributeFor(Model $model): bool
    {
        $exist = $this->isBlockedFor($model);

        $this->setAttribute('blocked', $exist);

        return $this->blocked;
    }

    /**
     * Check if the current item is blocked for the given model.
     */
    public function isBlockedFor(Model $model): bool
    {
        return $this->queryBlockedFor($model, function ($query) {
            $query->where('blocked_id', $this->getKey());
        })
            ->exists();
    }

    private function queryBlockedFor(Model $model, ?callable $callback = null): Builder
    {
        $query = Blocked::query()
            ->where('blocked_type', $this->getMorphClass())
            ->where('blocker_type', $model->getMorphClass())
            ->where('blocker_id', $model->getKey());

        return tap($query, $callback);
    }
}
