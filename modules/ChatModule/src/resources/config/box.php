<?php

return [
    'modules' => [

    ],
    'routes' => [
        'files' => ['api', 'channels'],
        'prefix' => 'api/v1/chat',
        'middleware' => ['api'],
    ],
    'views' => [
        'namespace' => 'chat',
    ],
    'direct_chat' => [
        'requires_approval' => env('CHAT_REQUIRES_APPROVAL', false),
    ],

    /**
     * Set this configuration, at when will the backend assume in minutes the user is
     * online or offline, which is by default set to 5 mintes.
     *
     * Example. If the last_active_at and current time has difference in minutes equal
     * or less than 5 minutes, the user is considered online.
     */
    'last_active_interval' => env('CHAT_LAST_ACTIVE_INTERVAL', 5),
];
