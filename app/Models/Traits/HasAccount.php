<?php

namespace App\Models\Traits;

use Appetiser\Auth\Models\User;

trait HasAccount
{
    public function account()
    {
        return $this->morphOne(User::class, 'accountable');
    }
}
