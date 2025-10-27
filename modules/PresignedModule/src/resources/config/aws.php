<?php

return [
    'access_key' => env('AWS_ACCESS_KEY_ID', null),
    'secret_key' => env('AWS_SECRET_ACCESS_KEY', null),
    'region' => env('AWS_REGION', 'ap-southeast-2'),
    'source' => env('WS_SOURCE_BUCKET', null),
];
