<?php

namespace Appetiser\Admin\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Illuminate\Routing\Router
 */
class Admin extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'admin.router';
    }

    public static function routes(array $options = [])
    {
        static::$app->make('router')->adminAuth($options);
    }
}
