<?php

return [
    'modules' => [

    ],
    'routes' => [
        'files' => ['api'],
        'prefix' => 'api/v1',
        'middleware' => ['api'],
    ],
    'services' => [
        'google' => [
            'places_api' => env('PLACES_API_KEY'),
            'places_restrict_country' => env('PLACES_RESTRICT_COUNTRY'),
        ],
    ],
];
