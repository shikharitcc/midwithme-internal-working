<?php

namespace App\Providers;

use App\Services\HubSpotService;
use HubSpot\Factory;
use Illuminate\Support\ServiceProvider;
use HubSpot\Client\Crm\Contacts\Api\BasicApi;

class HubSpotServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(BasicApi::class, function ($app) {
            $client = Factory::createWithAccessToken(config('services.hubspot.access_key'));
            return $client->crm()->contacts()->basicApi();

        });

        $this->app->singleton(HubSpotService::class, function ($app) {
            return new HubSpotService($app->make(BasicApi::class));
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
