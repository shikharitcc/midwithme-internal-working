<?php

namespace App\Models\Traits\User;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

trait EagerLoadMatchedUserInterests
{
    public function scopeEagerLoadUserInterestsWithMatched(Builder $query, $toCompareUserInterests): void
    {
        $toCompareUserInterestIds = $this->getComparableUserInterestIds($toCompareUserInterests);

        $query->with(['userInterests' => function ($query) use ($toCompareUserInterestIds) {
            return $this->baseQueryMatchedUserInterests($query, $toCompareUserInterestIds);
        }]);
    }

    public function loadUserInterestsWithMatched(?Collection $toCompareUserInterests = null): self
    {
        $toCompareUserInterestIds = $this->getComparableUserInterestIds($toCompareUserInterests);

        $this->load(['userInterests' => function ($query) use ($toCompareUserInterestIds) {
            return $this->baseQueryMatchedUserInterests($query, $toCompareUserInterestIds);
        }]);

        return $this;
    }

    private function baseQueryMatchedUserInterests(HasMany $query, array $toCompareUserInterestIds): void
    {
        $placeholders = count($toCompareUserInterestIds) ? str_repeat('?,', count($toCompareUserInterestIds) - 1).'?' : '?';

        $bindings = count($toCompareUserInterestIds) ? $toCompareUserInterestIds : [0 => null];

        $query->select(
            'user_interests.*',
            DB::raw("(CASE WHEN user_interests.interest_id IN ({$placeholders}) THEN 1 ELSE 0 END) AS is_interest_matched")
        )
            ->setBindings($bindings)
            ->with('interest')
            ->orderBy('is_interest_matched', 'DESC');
    }

    private function getComparableUserInterestIds(?Collection $toCompareUserInterests = null): array
    {
        return $toCompareUserInterests ? $toCompareUserInterests->pluck('interest_id')->toArray() : [];
    }
}
