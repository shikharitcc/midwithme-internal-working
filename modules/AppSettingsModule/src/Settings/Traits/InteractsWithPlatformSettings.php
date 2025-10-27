<?php

namespace Appetiser\AppSettings\Settings\Traits;

use Appetiser\AppSettings\Enums\Platform;
use Appetiser\AppSettings\Settings\AppStoreSettings;
use Appetiser\AppSettings\Settings\PlayStoreSettings;

trait InteractsWithPlatformSettings
{
    protected array $platformSettings = [
        Platform::IOS => AppStoreSettings::class,
        Platform::ANDROID => PlayStoreSettings::class,
    ];

    public function getPlatformSettings(string $platform)
    {
        return app($this->platformSettings[$platform]);
    }
}
