<?php

use Appetiser\Auth\Models\User;

return [
    'modules' => [

    ],
    'routes' => [
        'files' => ['api'],
        'prefix' => 'api/v1',
        'middleware' => ['api'],
    ],
    'views' => [
        'namespace' => 'notification',
    ],
    'reportables' => [
        User::class,
    ],
];
