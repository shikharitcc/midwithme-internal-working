<?php

namespace Appetiser\SearchLocation\Providers;

use Appetiser\SearchLocation\Contracts\Places\Api as PlacesApiContract;
use Appetiser\SearchLocation\Facades\Places;
use Appetiser\SearchLocation\Services\PlacesApi;
use Konekt\Concord\BaseBoxServiceProvider;
use SKAgarwal\GoogleApi\PlacesApi as GooglePlacesApi;

class ModuleServiceProvider extends BaseBoxServiceProvider
{
    public function register(): void
    {
        parent::register();

        $this->app->singleton(GooglePlacesApi::class, function ($app) {
            return new GooglePlacesApi($this->config('services.google.places_api'));
        });
        $this->app->singleton(
            PlacesApiContract::class,
            function () {
                return new PlacesApi($this->config('services.google.places_restrict_country'));
            }
        );

        $this->app->alias(Places::class, 'Places');
    }
}
