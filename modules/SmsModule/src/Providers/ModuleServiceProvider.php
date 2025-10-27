<?php

namespace Appetiser\Sms\Providers;

use Appetiser\Sms\Services\Drivers\LogDriver;
use Appetiser\Sms\Services\Drivers\SnsDriver;
use Appetiser\Sms\Services\Drivers\TwilioDriver;
use Appetiser\Sms\Services\SmsManager;
use Konekt\Concord\BaseBoxServiceProvider;

class ModuleServiceProvider extends BaseBoxServiceProvider
{
    public function register()
    {
        parent::register();

        if (! app()->configurationIsCached()) {
            $this->registerConfigFiles();
        }

        $this->registerSmsDrivers();
    }

    private function registerConfigFiles(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../resources/config/services.php', 'services');
    }

    private function registerSmsDrivers(): void
    {
        $this->app->singleton('sms', fn ($app) => new SmsManager($app));

        app('sms')->extend('twilio', fn ($app) => new TwilioDriver(
            config('services.twilio.account_sid'),
            config('services.twilio.auth_token'),
            config('services.twilio.from')
        ));

        app('sms')->extend('sns', fn ($app) => new SnsDriver(config('services.sns.region')));

        app('sms')->extend('log', fn ($app) => new LogDriver);
    }
}
