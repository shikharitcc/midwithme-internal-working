<?php

use Appetiser\Admin\Http\Controllers\Admin\AuthController;
use Appetiser\Admin\Http\Controllers\Admin\ProfileController;

return [
    /*
    |--------------------------------------------------------------------------
    | Default Route Controllers
    |--------------------------------------------------------------------------
    |
    | Here you may overwrite the default controller used by admin. Be sure the
    | that the existing methods are still available for the default route methods
    | to work.
    |
    */

    'controllers' => [
        'auth' => AuthController::class,
        'profile' => ProfileController::class,
    ],
];
