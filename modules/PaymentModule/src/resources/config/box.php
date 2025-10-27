<?php

return [
    'routes' => [
        'files' => ['api', 'web'],
        'prefix' => 'api/v1',
        'middleware' => ['api'],
    ],
    'connect' => [
        'web_app_url' => env('WEB_APP_URL', 'https://localhost.test'), // This is the frontend base url
        'redirect_url' => ('/account/payouts'), // This will be the redirect after successful account creation
    ],
];
