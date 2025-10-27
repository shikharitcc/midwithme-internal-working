<?php

namespace Appetiser\Admin\Providers;

use App\Support\Models;
use Appetiser\Admin\Console\Commands\CreateNewAdmin;
use Appetiser\Admin\Facades\Admin as AdminRoute;
use Appetiser\Admin\Http\Resources\AdminResource;
use Appetiser\Admin\Livewire\ListAdmins;
use Appetiser\Admin\Models\Admin;
use Konekt\Concord\BaseBoxServiceProvider;
use Livewire\Livewire;

class ModuleServiceProvider extends BaseBoxServiceProvider
{
    public function register(): void
    {
        parent::register();

        $this->app->register(AdminRouteServiceProvider::class);
        $this->app->alias(AdminRoute::class, 'Admin');

        $this->registerResources();
        $this->registerCommands();
        $this->registerLivewireComponents();
    }

    public function boot(): void
    {
        parent::boot();

        $this->setAuthConfigs();
        $this->publishAdminConfig();

        Livewire::component('admin::list-admins', ListAdmins::class);
    }

    protected function registerResources(): void
    {
        Models::registerModel(Admin::class, AdminResource::class, 'admin');
    }

    protected function registerCommands(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([CreateNewAdmin::class]);
        }
    }

    protected function setAuthConfigs(): void
    {
        config()->set('auth.guards.admin.driver', 'sanctum');
        config()->set('auth.guards.admin.provider', 'admins');

        config()->set('auth.providers.admins.driver', 'eloquent');
        config()->set('auth.providers.admins.model', Admin::class);

        config()->set('auth.guards.cms_admin.driver', 'session');
        config()->set('auth.guards.cms_admin.provider', 'cms_admins');
        config()->set('auth.providers.cms_admins.driver', 'eloquent');
        config()->set('auth.providers.cms_admins.model', Admin::class);
    }

    protected function publishAdminConfig(): void
    {
        $this->publishes([
            __DIR__.'/../resources/config/admin.php' => config_path('admin.php'),
        ], 'admin-config');
    }

    protected function registerLivewireComponents()
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'test');
    }
}
