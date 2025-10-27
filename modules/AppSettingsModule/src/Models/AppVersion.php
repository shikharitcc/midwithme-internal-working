<?php

namespace Appetiser\AppSettings\Models;

use Appetiser\AppSettings\Enums\Platform;
use Appetiser\AppSettings\Settings\Traits\InteractsWithPlatformSettings;
use Illuminate\Database\Eloquent\Model;

class AppVersion extends Model
{
    use InteractsWithPlatformSettings;

    protected $fillable = [
        'platform',
        'version',
        'upgrade_guide',
        'title',
        'message',
        'store_url',
    ];

    protected $casts = [
        'platform' => Platform::class,
    ];

    /**
     * Get the store link of the platform, if null use the default platform store link.
     */
    public function getStoreUrlAttribute(?string $value): ?string
    {
        return $value ?: $this->getPlatformSettings($this->platform)->store_url;
    }
}
