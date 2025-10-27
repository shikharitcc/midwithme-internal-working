<?php

namespace App\Models\Traits\StudentMidwife;

use App\Models\UserInterest;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

trait OrderByMatchedInterests
{
    public function scopeOrderByMatchedInterest(Builder $query, array $interestIds, string $direction = 'desc')
    {
        $column = UserInterest::select(DB::raw('COUNT(*) matched_interest_count'))
            ->whereColumn('user_id', 'users.id')
            ->whereIn('interest_id', $interestIds)
            ->groupBy('user_id');

        $query->addSelect([
            'matched_interest_count' => $column,
        ]);

        return $query->orderBy($column, $direction);
    }
}
