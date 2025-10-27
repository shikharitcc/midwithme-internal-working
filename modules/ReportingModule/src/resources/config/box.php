<?php

use App\Models\Mum;
use App\Models\StudentMidwife;
use Appetiser\Auth\Models\User;
use Appetiser\Chat\Models\Channel;

return [
    'modules' => [],
    'routes' => [
        'files' => ['api'],
        'prefix' => 'api/v1',
        'middleware' => ['api'],
    ],
    'views' => [
        'namespace' => 'reporting',
    ],
    'reportables' => [
        User::class,
        Channel::class,
        Mum::class,
        StudentMidwife::class,
    ],
    'report_types' => [
        null => '',
        'users' => 'Users',
        'products' => 'Products',
        'posts' => 'Posts',
    ],
];
