<?php

return [
    'modules' => [],
    'routes' => [
        'files' => ['api'],
        'prefix' => 'api/v1',
        'middleware' => ['api'],
    ],
    'views' => [
        'namespace' => 'pre-signed',
    ],
    'stale_unassigned_media_age' => env('STALE_UNASSIGNED_MEDIA_AGE', '90 days'),
    'allowed_model_mime_types' => [
        Appetiser\Auth\Models\User::class => [
            'image/jpeg',
            'image/png',
            'image/heic',
            'video/mp4',
            'application/pdf',
        ],
    ],
    'allowed_mime_types' => [
        'image/jpeg',
        'image/png',
        'image/heic',
        'video/mp4',
        'application/pdf',
    ],
];
