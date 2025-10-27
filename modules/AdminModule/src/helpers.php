<?php

use Appetiser\Admin\Models\Admin;
use Illuminate\Contracts\Auth\Authenticatable;

if (! function_exists('admin')) {
    /**
     * Get the currently authenticated user.
     *
     * @return Admin|Authenticatable
     */
    function admin(): Authenticatable
    {
        return auth()->user();
    }
}
