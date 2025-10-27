<?php

namespace Appetiser\Notification\Providers;

use App\Support\Models;
use Appetiser\Notification\Http\Resources\NotificationResource;
use Appetiser\Notification\Models\Notification;
use Konekt\Concord\BaseBoxServiceProvider;

class ModuleServiceProvider extends BaseBoxServiceProvider
{
    public function register(): void
    {
        parent::register();

        $this->registerResources();
    }

    public function boot(): void
    {
        parent::boot();
    }

    protected function registerResources(): void
    {
        Models::registerModel(Notification::class, NotificationResource::class, 'notifications');
    }
}
