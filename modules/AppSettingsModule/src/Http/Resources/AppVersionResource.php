<?php

namespace Appetiser\AppSettings\Http\Resources;

use Appetiser\AppSettings\Enums\UpgradeType;
use Appetiser\AppSettings\Settings\Traits\InteractsWithPlatformSettings;
use Illuminate\Http\Resources\Json\JsonResource;

class AppVersionResource extends JsonResource
{
    use InteractsWithPlatformSettings;

    public function toArray($request): array
    {
        $settings = $this->getPlatformSettings($this->platform);

        return [
            'id' => $this->id,
            'platform' => $this->platform,
            'version' => $this->version,
            'upgrade_guide' => $this->upgrade_guide ?: UpgradeType::DEFAULT,
            'title' => $this->title,
            'message' => $this->message,
            'store_url' => $this->store_url ?: $settings->store_url,
        ];
    }
}
