<?php

namespace Appetiser\Admin\Providers;

use Appetiser\Admin\Models\Admin;
use Appetiser\Admin\Support\AdminRouteMethods;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AdminRouteServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton('admin.router', function ($app) {
            return Route::middleware(['api', 'auth:admin']);
        });
    }

    public function boot()
    {
        Route::mixin(new AdminRouteMethods);
        Route::model('admin', Admin::class);
    }
}
