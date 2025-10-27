<?php

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Model;

if (! function_exists('user')) {
    /**
     * Get the currently authenticated user.
     */
    function user(): Authenticatable|Model
    {
        return auth()->user();
    }
}
