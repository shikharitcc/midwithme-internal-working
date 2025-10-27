<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Appetiser\Auth\Models\User;

class HiddenScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        /** @var User $user */
        $user = auth()->user();
        
        if ($user && $user instanceof User && $user?->isStudentMidwife()) {
            $builder->whereNull('hidden_at');
        }
    }
}
