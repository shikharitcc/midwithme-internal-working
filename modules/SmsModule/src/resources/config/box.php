<?php

return [
    'routes' => [
        'files' => [],
    ],
    'views' => [
        'namespace' => 'sms',
    ],
    'driver' => env('SMS_DRIVER', 'log'), // possible values: 'log', 'twilio', 'sns'
];
