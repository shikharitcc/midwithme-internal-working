<?php

return [
    'modules' => [],
    'routes' => [
        [
            'files' => ['api'],
            'prefix' => 'api/v1',
            'middleware' => ['api'],
        ],
        [
            'files' => ['web'],
            'prefix' => '',
        ],
    ],
    'views' => [
        'namespace' => 'app-settings',
    ],

    'page_source' => env('PAGE_SOURCE', 'static'),
    'enable_page_terms_of_service' => (bool) env('ENABLE_TC_PAGE', false),
    'enable_page_privacy' => (bool) env('ENABLE_PP_PAGE', false),
];
