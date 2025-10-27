<?php

namespace Appetiser\Location\Models\Traits;

use Appetiser\Location\Models\Location;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Facades\DB;

trait HasLocation
{
    /*
    |--------------------------------------------------------------------------
    | This trait help us implement location features faster,
    | Where nearby feature are needed.
    |
    | If Performance is required, it is much better to have the coordinates
    | column directly in your table to avoid joining of tables.
    |
    | This has been tested and have an average 300ms speed on a One hundred
    | thousand data set on a virtual box machine.
    |--------------------------------------------------------------------------
    */

    public function location(): MorphOne
    {
        return $this->morphOne(Location::class, 'locationable');
    }

    public function setLocation(float $latitude, float $longitude, $location): Location
    {
        /**
         * We will store the longitude and latitude to act as cache,
         * so that when we need to get it we don't have to compute it,
         * Saving cpu calculations since Storage is cheap.
         * Same thing with coordinates, we will save the computed point to
         * save some resources.
         */
        return $this->location()->updateOrCreate(
            [
                'locationable_type' => $this->getMorphClass(),
                'locationable_id' => $this->getKey(),
            ],
            [
                'longitude' => $longitude,
                'latitude' => $latitude,
                'place_id' => $location['place_id'],
                'address' => $location['address'],

                'line1' => isset($location['line1']) ? $location['line1'] : null,
                'line2' => isset($location['line2']) ? $location['line2'] : null,
                'city' => isset($location['city']) ? $location['city'] : null,
                'state' => isset($location['state']) ? $location['state'] : null,
                'postal_code' => isset($location['postal_code']) ? $location['postal_code'] : null,

                'coordinates' => DB::raw("ST_SRID(Point({$longitude}, {$latitude}), 4326)"),
            ]
        );
    }

    /**
     * Safely create a inner join for our locations table.
     */
    private function safelyJoin(Builder $query): void
    {
        $table = (new Location)->getTable();

        /**
         * Check if table was already joined
         */
        if (collect($query->getQuery()->joins)->pluck('table')->contains($table)) {
            return;
        }

        $model = $query->getModel();

        $query->join($table, function ($join) use ($model) {
            $join->on($model->location()->qualifyColumn('locationable_id'), $model->getQualifiedKeyName());
            $join->where($model->location()->qualifyColumn('locationable_type'), $model->getMorphClass());
        });

        if (is_null($query->getQuery()->columns)) {
            $query->select($model->qualifyColumn('*'));
        }
    }

    /**
     * Filter results that distance are within the radius
     */
    public function scopeWithinDistanceTo(
        Builder $query,
        float $latitude,
        float $longitude,
        int $distanceInMeters
    ): void {
        $this->safelyJoin($query);

        $query->whereRaw(Location::rawSTDistanceQuery($latitude, $longitude).' <= ?', [$distanceInMeters]);
    }

    /**
     * Appends a distance property to our result.
     */
    public function scopeAppendDistanceTo(Builder $query, float $latitude, float $longitude): void
    {
        $this->safelyJoin($query);

        if (is_null($query->getQuery()->columns)) {
            $query->select($query->getModel()->qualifyColumn('*'));
        }

        /**
         * The value of distance is in meters.
         */
        $query->addSelect([DB::raw(Location::rawSTDistanceQuery($latitude, $longitude).' as distance')]);

        $query->withCasts([
            'distance' => 'float',
        ]);
    }

    /**
     * Appends the coordinates in the select query.
     */
    public function scopeAppendCoordinates(Builder $query): void
    {
        $this->safelyJoin($query);

        if (is_null($query->getQuery()->columns)) {
            $query->select($query->getModel()->qualifyColumn('*'));
        }

        $query->addSelect([
            DB::raw((new Location)->qualifyColumn('latitude')),
            DB::raw((new Location)->qualifyColumn('longitude')),
        ]);

        $query->withCasts([
            'latitude' => 'float',
            'longitude' => 'float',
        ]);
    }
}
