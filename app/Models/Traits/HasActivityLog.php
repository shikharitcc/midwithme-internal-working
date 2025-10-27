<?php

namespace App\Models\Traits;

use App\Models\UserActivityLog;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\DB;

trait HasActivityLog
{
    public function activityLogs(): MorphMany
    {
        return $this->morphMany(UserActivityLog::class, 'accountable');
    }

    public function scopeActivityLogCount(Builder $query): void
    {
        $baseTable = $this->getTable();

        $query->addSelect([
            'activity_log_count' => DB::table('user_activity_logs')
                ->selectRaw('COUNT(*) as activity_count')
                ->whereColumn('user_activity_logs.accountable_id', "{$baseTable}.id")
                ->where('user_activity_logs.accountable_type', $this->getMorphClass()),
        ]);
    }

    public function scopeOrderByActivityLogCount(Builder $query, $direction = 'desc')
    {
        $baseTable = $this->getTable();

        $column = UserActivityLog::select(DB::raw('COUNT(*) as activity_count'))
            ->whereColumn('user_activity_logs.accountable_id', "{$baseTable}.id")
            ->where('user_activity_logs.accountable_type', $this->getMorphClass())
            ->groupBy('user_activity_logs.accountable_id');

        return $query->orderBy($column, $direction);
    }
}
