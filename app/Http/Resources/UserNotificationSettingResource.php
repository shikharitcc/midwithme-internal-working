<?php

namespace App\Http\Resources;

use App\Http\Resources\V2\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserNotificationSettingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'is_email_enabled' => $this->is_email_enabled,
            'user' => UserResource::make($this->whenLoaded('user')),
            'notification_setting' => NotificationSettingResource::make($this->whenLoaded('notificationSetting')),
        ];
    }
}
