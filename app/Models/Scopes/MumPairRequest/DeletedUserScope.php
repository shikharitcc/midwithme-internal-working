<?php

namespace App\Models\Scopes\MumPairRequest;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class DeletedUserScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        $builder->where(function (Builder $builder) {
            $builder->whereHas('studentMidwife.account');
            $builder->whereHas('mum.account');
        });
    }
}
