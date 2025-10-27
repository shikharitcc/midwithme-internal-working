<?php

namespace App\Policies;

use Appetiser\Admin\Models\Admin;
use Appetiser\Auth\Models\User;

class WhitelistEmailPolicy
{
    public function viewAny(User | Admin $user): bool
    {
        return false;
    }
}
