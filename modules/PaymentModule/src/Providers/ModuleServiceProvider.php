<?php

namespace Appetiser\Payment\Providers;

use Illuminate\Http\Request;
use Konekt\Concord\BaseBoxServiceProvider;
use Stripe\File;
use Stripe\StripeClient;

class ModuleServiceProvider extends BaseBoxServiceProvider
{
    public function register(): void
    {
        parent::register();

        $this->registerConfigFiles();

        $this->app->singleton(StripeClient::class, function () {
            return new StripeClient(config('cashier.secret'));
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        /**
         * Convert an uploaded file to a stripe file.
         */
        Request::macro('asStripeFile', function ($key, $purpose) {
            $params = [
                'purpose' => $purpose,
                'file' => fopen(request()->file($key)->getRealPath(), 'r'),
            ];

            return File::create($params, [
                'api_key' => env('STRIPE_SECRET'),
            ]);
        });
    }

    protected function registerConfigFiles(): void
    {
        if (! app()->configurationIsCached()) {
            $this->mergeConfigFrom(__DIR__.'/../resources/config/cashier.php', 'cashier');
        }
    }
}
