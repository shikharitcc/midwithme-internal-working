<?php

namespace Appetiser\Location\Models;

use Appetiser\Location\Factories\LocationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'longitude',
        'latitude',
        'address',
        'line1',
        'line2',
        'city',
        'state',
        'postal_code',
        'place_id',
        'coordinates',
    ];

    protected $appends = ['short_address'];

    protected $hidden = [
        'coordinates',
    ];

    protected static function newFactory(): LocationFactory
    {
        return LocationFactory::new();
    }

    /**
     * Builds the raw distance query.
     */
    public static function rawSTDistanceQuery(float $latitude, float $longitude): string
    {
        $qualifiedColumn = (new self)->qualifyColumn('coordinates');

        return "ST_Distance(
            ST_Transform({$qualifiedColumn}, 3857),
            ST_Transform(ST_GeomFromText('POINT({$latitude} {$longitude})', 4326), 3857)
        ) / 1000";
    }

    public function getShortAddressAttribute(): ?string
    {
        return match (true) {
            filled($this->city) && filled($this->state) && filled($this->postal_code) => "{$this->city}, {$this->state}, {$this->postal_code}",
            blank($this->city) && filled($this->state) && filled($this->postal_code) => "{$this->state}, {$this->postal_code}",
            blank($this->city) && filled($this->state) && blank($this->postal_code) => "{$this->state}",
            default => null,
        };
    }
}
