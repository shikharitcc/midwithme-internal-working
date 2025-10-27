<?php

namespace Appetiser\Media\Providers;

use App\Support\Models;
use Appetiser\Media\Http\Resources\MediaResource;
use Appetiser\Media\Models\Media;
use Appetiser\Media\Policies\MediaPolicy;
use Illuminate\Support\Facades\Gate;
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

        $this->registerPolicies();
    }

    protected function registerResources(): void
    {
        Models::registerModel(Media::class, MediaResource::class, 'media');
    }

    protected function registerPolicies(): void
    {
        Gate::policy(Media::class, MediaPolicy::class);
    }
}
