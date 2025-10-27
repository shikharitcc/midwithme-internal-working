<?php

return [
    'modules' => [
        /**
         * Example:
         * VendorA\ModuleX\Providers\ModuleServiceProvider::class,
         * VendorB\ModuleY\Providers\ModuleServiceProvider::class
         */
        \Appetiser\Auth\Providers\ModuleServiceProvider::class,
        \Appetiser\Media\Providers\ModuleServiceProvider::class,
        \Appetiser\Sms\Providers\ModuleServiceProvider::class,
        \Appetiser\PreSigned\Providers\ModuleServiceProvider::class,
        \Appetiser\Admin\Providers\ModuleServiceProvider::class,
        \Appetiser\SearchLocation\Providers\ModuleServiceProvider::class,
        \Appetiser\Location\Providers\ModuleServiceProvider::class,
        \Appetiser\Blocking\Providers\ModuleServiceProvider::class,
        \Appetiser\Reporting\Providers\ModuleServiceProvider::class,
        // \Appetiser\Chat\Providers\ModuleServiceProvider::class,
        \Appetiser\AppSettings\Providers\ModuleServiceProvider::class,
        \Appetiser\Notification\Providers\ModuleServiceProvider::class,
        \Appetiser\Payment\Providers\ModuleServiceProvider::class,

    ],
    'register_route_models' => true,
];
