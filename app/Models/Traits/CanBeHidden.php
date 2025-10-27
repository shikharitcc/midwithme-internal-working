<?php

namespace App\Models\Traits;

use App\Models\Scopes\HiddenScope;
use Illuminate\Database\Eloquent\Builder;

trait CanBeHidden
{
    protected static function bootCanBeHidden(): void
    {
        static::addGlobalScope(new HiddenScope);
    }

    public function scopeWithHidden(Builder $query)
    {
        $query->withoutGlobalScope(HiddenScope::class);
    }

    public function scopeOnlyHidden(Builder $query)
    {
        $query->whereNotNull('hidden_at');
    }
}