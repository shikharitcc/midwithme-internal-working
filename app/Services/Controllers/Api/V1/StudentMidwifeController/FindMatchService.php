<?php

namespace App\Services\Controllers\Api\V1\StudentMidwifeController;

use App\Models\Hospital;
use App\Models\StudentMidwife;
use Appetiser\Auth\Models\User;
use Appetiser\Location\Models\Location;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\QueryBuilder;

class FindMatchService
{
    public static function init(): static
    {
        return new static;
    }

    public function findMatch(array $location, ?int $hospitalId, ?bool $isHomeBirth, ?bool $isPrimaryHospital = null)
    {
        return QueryBuilder::for(User::class)
            ->with([
                'avatar',
                'accountable.location',
                'accountable.studentMidwifeHospitals',
            ])
            ->where('accountable_type', (new StudentMidwife)->getMorphClass())
            ->whereNotNull('onboarded_at')
            ->whereHasMorph(
                'accountable',
                [StudentMidwife::class],
                function ($query) use ($hospitalId, $location, $isHomeBirth, $isPrimaryHospital) {
                    if ($isPrimaryHospital && $hospitalId) {
                        // Primary hospital is selected - match by hospital location distance
                        $this->filterByHospitalLocationDistance($hospitalId, $query);
                    } elseif ($isPrimaryHospital === false &&
                    ! empty($location['latitude']) &&
                    ! empty($location['longitude'])
                    ) {
                        // Hospital is "I don't know yet" or affiliate hospital - match by home location radius
                        $this->whereWithinTravelRadius($location['latitude'], $location['longitude'], $query);
                    } else {
                        // Fallback logic for other scenarios
                        $query->where(function ($q) use ($hospitalId, $location, $isHomeBirth) {
                            if ($hospitalId) {
                                $q->orWhere(function ($q2) use ($hospitalId): Builder {
                                    return $this->filterByHospitalLocationDistance($hospitalId, $q2);
                                });
                            }

                            if ($isHomeBirth &&
                            ! empty($location['latitude']) &&
                            ! empty($location['longitude'])
                            ) {
                                $q->orWhere(function ($q2) use ($location) {
                                    return $this->whereWithinTravelRadius(
                                        $location['latitude'],
                                        $location['longitude'],
                                        $q2
                                    );
                                });
                            }
                        });
                    }
                }
            )
            ->exists();
    }

    public function whereWithinTravelRadius(float $latitude, float $longitude, Builder $query): Builder
    {
        $locationDistanceRawQuery = Location::rawSTDistanceQuery($latitude, $longitude);
        $rawDistanceSubquery = Location::select(DB::raw($locationDistanceRawQuery))
            ->whereColumn('locationable_id', 'student_midwives.id')
            ->where('locationable_type', (new StudentMidwife)->getMorphClass());

        $query->where(function ($subQuery) use ($rawDistanceSubquery) {
            $subQuery->whereRaw(
                "({$rawDistanceSubquery->toSql()}) <= student_midwives.can_travel_up_to_radius / 1000",
                $rawDistanceSubquery->getBindings()
            );
        });

        return $query;
    }

    private function filterByHospitalLocationDistance(?int $hospitalId, Builder $query): Builder
    {
        $hospital = Hospital::find($hospitalId);

        if ($hospital && $hospital->latitude && $hospital->longitude) {
            $query = $this->whereWithinTravelRadius(
                latitude: $hospital->latitude,
                longitude: $hospital->longitude,
                query: $query
            );
        }

        return $query;
    }
}
