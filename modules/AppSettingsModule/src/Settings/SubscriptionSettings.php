<?php

namespace Appetiser\AppSettings\Settings;

use Spatie\LaravelSettings\Settings;

class SubscriptionSettings extends Settings
{
    public ?bool $is_bypass_enabled;

    public static function group(): string
    {
        return 'subscription-settings';
    }
}
