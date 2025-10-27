<?php

namespace App\Models\Traits\StudentMidwife;

use App\Models\StudentMidwife;
use Appetiser\Location\Models\Location;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

trait OrderByLocationDistance
{
    public function scopeOrderByLocationDistance(Builder $query, float $latitude, float $longitude, string $fieldName, bool $isMumHomeBirth = false, string $direction = 'asc')
    {
        $radius = StudentMidwife::select('can_travel_up_to_radius')
            ->whereColumn('id', 'users.accountable_id');

        $restriction = StudentMidwife::select('has_hospital_restriction')
            ->whereColumn('id', 'users.accountable_id');

        $query->addSelect([
            'can_travel_up_to_radius' => $radius,
            'has_hospital_restriction' => $restriction,
        ]);

        // distance in KM
        $locationDistanceRawQuery = Location::rawSTDistanceQuery($latitude, $longitude);

        if ($isMumHomeBirth) {
            $locationDistanceQuery = DB::raw("
                CASE
                    WHEN has_hospital_restriction IS NULL OR has_hospital_restriction = 0
                        THEN CASE
                            WHEN {$locationDistanceRawQuery} <= can_travel_up_to_radius
                                THEN {$locationDistanceRawQuery}
                                ELSE NULL
                        END
                    ELSE {$locationDistanceRawQuery}
                END as distance");
        } else {
            $locationDistanceQuery = DB::raw($locationDistanceRawQuery.' AS distance');
        }

        $column = Location::select($locationDistanceQuery)
            ->whereColumn('locationable_id', 'users.accountable_id')
            ->where('locationable_type', (new StudentMidwife)->getMorphClass())
            ->orderBy('distance', $direction);

        $query->addSelect([
            $fieldName => $column,
        ]);

        return $query->orderBy(DB::raw("-{$fieldName}"), $direction === 'asc' ? 'desc' : 'asc');
    }
}
