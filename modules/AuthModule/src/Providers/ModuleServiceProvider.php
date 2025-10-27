<?php

namespace Appetiser\Auth\Providers;

use App\Support\Models;
use Appetiser\Auth\Console\Commands\AclSync;
use Appetiser\Auth\Http\Resources\PasswordResetResource;
use Appetiser\Auth\Http\Resources\UserResource;
use Appetiser\Auth\Middleware\RecaptchaTokenMiddleware;
use Appetiser\Auth\Middleware\VerificationTokenMiddleware;
use Appetiser\Auth\Models\PasswordReset;
use Appetiser\Auth\Models\User;
use Appetiser\Auth\Policies\UserPolicy;
use Appetiser\Media\Http\Resources\MediaResource;
use Appetiser\Media\Models\Media;
use Illuminate\Support\Facades\Gate;
use Konekt\Concord\BaseBoxServiceProvider;
use Spatie\Permission\Middlewares\RoleMiddleware;

class ModuleServiceProvider extends BaseBoxServiceProvider
{
    protected $models = [
        User::class,
    ];

    public function register(): void
    {
        parent::register();

        $this->app->register(SanctumServiceProvider::class);

        if (! app()->configurationIsCached()) {
            $this->mergeConfigFrom(__DIR__.'/../resources/config/permission.php', 'permission');
            $this->mergeConfigFrom(__DIR__.'/../resources/config/media-library.php', 'media-library');
            $this->mergeConfigFrom(__DIR__.'/../resources/config/oauth.php', 'oauth');
            $this->mergeConfigFrom(__DIR__.'/../resources/config/recaptcha.php', 'recaptcha');
        }

        $this->registerResources();
        $this->registerCommands();
        $this->registerPolicies();
    }

    public function boot(): void
    {
        parent::boot();

        config()->set('auth.guards.api.driver', 'sanctum');

        $this->app->alias(VerificationTokenMiddleware::class, 'verification-token');
        $this->app->alias(RoleMiddleware::class, 'user.role');
        $this->app->alias(RecaptchaTokenMiddleware::class, 'recaptcha');
    }

    protected function registerCommands(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                AclSync::class,
            ]);
        }
    }

    protected function registerResources(): void
    {
        Models::registerModel(User::class, UserResource::class, 'user');
        Models::registerModel(Media::class, MediaResource::class, 'media');
        Models::registerModel(PasswordReset::class, PasswordResetResource::class, 'password_resets');
    }

    protected function registerPolicies(): void
    {
        Gate::policy(User::class, UserPolicy::class);

        Gate::define('update-onboarding-details', function (User $user) {
            return ! $user->isOnboarded();
        });
    }

    protected function languageFiles(): array
    {
        return [
            'auth' => ['*', '*'.DIRECTORY_SEPARATOR.'*'],
        ];
    }
}
