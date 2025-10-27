<?php

namespace App\Services\Controllers\Api\V1\StudentMidwifeController;

use App\Models\Mum;
use App\Models\MumPregnancy;
use App\Models\StudentMidwife;
use Appetiser\Auth\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class IndexService
{
    public static function init(): static
    {
        return new static;
    }

    public function getPagination(User $user, int $perPage = 4): LengthAwarePaginator
    {
        $user = $user->load(
            'userInterests',
            'accountable.location',
            'accountable.currentMumPregnancy.birthHospital',
            'accountable.currentMumPregnancy.homeBirthAffiliatedHospital'
        );

        $studentMidwifeUsers = QueryBuilder::for(User::class)
            ->where('accountable_type', (new StudentMidwife)->getMorphClass())
            ->with([
                'avatar',
                'accountable' => function ($query) use ($user) {
                    $query->with('location');
                    $query->eagerLoadStudentMidwifeHospitalsWithMatched($user->accountable->currentMumPregnancy);
                },
            ])
            ->eagerLoadUserInterestsWithMatched($user->userInterests)
            ->whereNotNull('onboarded_at')
            ->allowedFilters([
                AllowedFilter::scope('search', 'searchByEmail'),
                AllowedFilter::exact('email'),
                AllowedFilter::scope('studentMidwifeMatchHospital'),
                AllowedFilter::scope('studentMidwifeMatchInterests'),
            ]);

        // XXXXXX disabled list-time distance enforcement (home-only gating rolled back per Nick) XXXXXX
        // $studentMidwifeUsers = $this->applyEligibilityFilter($user, $studentMidwifeUsers);

        $studentMidwifeUsers = $this->queryOrderBy($user, $studentMidwifeUsers);

        return $studentMidwifeUsers->paginate($perPage);
    }

    // Placement Restriction paginator
    public function getPaginationForPlacementRestriction(User $user, int $hospitalId, int $perPage = 4): LengthAwarePaginator
    {
        $user = $user->load(
            'userInterests',
            'accountable.currentMumPregnancy'
        );

        $studentMidwifeUsers = QueryBuilder::for(User::class)
            ->where('accountable_type', (new StudentMidwife)->getMorphClass())
            ->with([
                'avatar',
                'accountable' => function ($query) use ($user) {
                    $query->with('location');
                    $query->eagerLoadStudentMidwifeHospitalsWithMatched($user->accountable->currentMumPregnancy);
                },
            ])
            ->eagerLoadUserInterestsWithMatched($user->userInterests)
            ->whereNotNull('onboarded_at')
            ->allowedFilters([
                AllowedFilter::scope('search', 'searchByEmail'),
                AllowedFilter::exact('email'),
                AllowedFilter::scope('studentMidwifeMatchInterests'),
            ])
            ->whereHasMorph(
                'accountable',
                [StudentMidwife::class],
                function ($q) use ($hospitalId) {
                    $q->whereHas('studentMidwifeHospitals', function ($h) use ($hospitalId) {
                        $h->where('hospital_id', $hospitalId);
                    });
                }
            );

        $studentMidwifeUsers = $this->orderByMatchedInterest($user, $studentMidwifeUsers)
            ->orderBy('users.id', 'asc');

        return $studentMidwifeUsers->paginate($perPage);
    }

    private function queryOrderBy(User $user, QueryBuilder $studentMidwifeUsers): QueryBuilder
    {
        /** @var Mum $mum */
        $mum = $user->accountable;

        /** @var MumPregnancy $currentMumPregnancy */
        $currentMumPregnancy = $mum->currentMumPregnancy;

        if (blank($user->onboarded_at)) {
            $studentMidwifeUsers = $studentMidwifeUsers->orderBy('onboarded_at', 'asc');

            $studentMidwifeUsers->latest();

            return $studentMidwifeUsers;
        }

        $studentMidwifeUsers = $this->orderbyMatchedHospital($mum, $studentMidwifeUsers);

        if ($currentMumPregnancy?->isHospitalBirth()) {
            $studentMidwifeUsers = $this->orderByHospitalLocationDistance($mum, $studentMidwifeUsers);
        } else {
            $studentMidwifeUsers = $this->orderByHomeLocationDistance($mum, $studentMidwifeUsers);
        }

        $studentMidwifeUsers = $this->orderByMatchedInterest($user, $studentMidwifeUsers);

        $studentMidwifeUsers->oldest();

        return $studentMidwifeUsers;
    }

    private function orderbyMatchedHospital(Mum $mum, QueryBuilder $studentMidwifeUsers): QueryBuilder
    {
        /** @var MumPregnancy $currentMumPregnancy */
        $currentMumPregnancy = $mum->currentMumPregnancy;

        if ($currentMumPregnancy?->birth_hospital_id) {
            $studentMidwifeUsers = $studentMidwifeUsers->orderByMatchedHospital($currentMumPregnancy->birth_hospital_id);
        }

        return $studentMidwifeUsers;
    }

    private function orderByHospitalLocationDistance(Mum $mum, QueryBuilder $studentMidwifeUsers): QueryBuilder
    {
        /** @var MumPregnancy $currentMumPregnancy */
        $currentMumPregnancy = $mum->currentMumPregnancy;

        if ($currentMumPregnancy?->birthHospital->latitude && $currentMumPregnancy?->birthHospital->longitude) {
            $studentMidwifeUsers = $studentMidwifeUsers->orderByLocationDistance(
                latitude: $currentMumPregnancy->birthHospital->latitude,
                longitude: $currentMumPregnancy->birthHospital->longitude,
                fieldName: 'hospital_location_distance',
                isMumHomeBirth: false,
            );
        }

        return $studentMidwifeUsers;
    }

    private function orderByHomeLocationDistance(Mum $mum, QueryBuilder $studentMidwifeUsers): QueryBuilder
    {
        if ($mum->location) {
            $studentMidwifeUsers = $studentMidwifeUsers->orderByLocationDistance(
                latitude: $mum->location->latitude,
                longitude: $mum->location->longitude,
                fieldName: 'home_location_distance',
                isMumHomeBirth: true,
            );
        }

        return $studentMidwifeUsers;
    }

    private function orderByMatchedInterest(User $user, QueryBuilder $studentMidwifeUsers): QueryBuilder
    {
        if ($user->userInterests->count()) {
            $studentMidwifeUsers = $studentMidwifeUsers->orderByMatchedInterest($user->userInterests->pluck('interest_id')->toArray());
        }

        return $studentMidwifeUsers;
    }

    // XXXXXX disabled (list-time distance gating that was added recently) XXXXXX
    /*
    private function applyEligibilityFilter(User $user, QueryBuilder $studentMidwifeUsers): QueryBuilder
    {
        /** @var Mum $mum * /
        $mum = $user->accountable;
        /** @var MumPregnancy|null $preg * /
        $preg = $mum?->currentMumPregnancy;

        $lat = $lng = null;

        if ($mum?->location?->latitude && $mum?->location?->longitude) {
            $lat = (float) $mum->location->latitude;
            $lng = (float) $mum->location->longitude;
        }

        if ($lat === null || $lng === null) {
            return $studentMidwifeUsers->whereRaw('0=1');
        }

        $studentMidwifeUsers->whereHasMorph(
            'accountable',
            [StudentMidwife::class],
            function ($q) use ($lat, $lng) {
                $this->whereWithinTravelRadius($lat, $lng, $q);
            }
        );

        return $studentMidwifeUsers;
    }

    private function whereWithinTravelRadius(float $latitude, float $longitude, $query): void
    {
        $locationDistanceRawQuery = Location::rawSTDistanceQuery($latitude, $longitude); // km

        $rawDistanceSubquery = Location::select(DB::raw($locationDistanceRawQuery))
            ->whereColumn('locationable_id', 'student_midwives.id')
            ->where('locationable_type', (new StudentMidwife)->getMorphClass());

        $query->where(function ($subQuery) use ($rawDistanceSubquery) {
            $subQuery->whereRaw(
                "({$rawDistanceSubquery->toSql()}) <= student_midwives.can_travel_up_to_radius / 1000",
                $rawDistanceSubquery->getBindings()
            );
        });
    }
    */
}
