<?php

namespace App\Models\Traits\MumPairRequest;

use App\Models\Scopes\UnpairScope;
use Illuminate\Database\Eloquent\Builder;

trait Unpaired
{
    protected static function bootUnpaired(): void
    {
        static::addGlobalScope(new UnpairScope);
    }

    public function scopeWithUnpaired(Builder $query)
    {
        $query->withoutGlobalScope(UnpairScope::class);
    }

    public function scopeOnlyUnpaired(Builder $query)
    {
        $query->whereNotNull('unpaired_at');
    }
}
