<?php

namespace Appetiser\Auth\Http\Resources;

use App\Http\Resources\MumResource;
use App\Http\Resources\StudentMidwifeResource;
use App\Http\Resources\UserInterestResource;
use App\Models\Mum;
use App\Models\StudentMidwife;
use Appetiser\Media\Http\Resources\MediaResource;
use Appetiser\Notification\Http\Resources\NotificationResource;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * @var \Appetiser\Auth\Models\User
     */
    public $resource;

    public function toArray($request): array
    {
        $payload = array_merge(
            $this->resource->only(
                [
                    'id',
                    'full_name',
                    'first_name',
                    'last_name',
                    'preferred_name',
                    'primary_name',
                    'description',
                    'birthdate',
                    'gender',
                    'email',
                    'phone_number',
                    'created_at',
                    'updated_at',
                    'blocked_at',
                    'onboarded_at',
                    'primary_username',
                    'is_free_tier_subscription',
                    'has_privacy_checked',
                ]
            ),
            [
                // Computed attributes
                'role' => $this->accountable_type,
                'full_name' => $this->resource->full_name,
                'email_verified' => $this->resource->isEmailVerified(),
                'phone_number_verified' => $this->resource->isPhoneNumberVerified(),
                'verified' => $this->resource->isVerified(),
                'avatar_permanent_url' => route(
                    'auth.user.avatar.show',
                    ['id' => $this->id, 'timestamp' => strval(optional($this->updated_at)->timestamp)]
                ),
                'avatar_permanent_thumb_url' => route(
                    'auth.user.avatar.showThumb',
                    ['id' => $this->id, 'timestamp' => strval(optional($this->updated_at)->timestamp)]
                ),
                'mine' => $this->id == optional(auth()->user())->id,
                $this->whenAppended('unread_notification_count', $this->merge([
                    'unread_notification_count' => $this->unread_notification_count,
                ])),
                $this->whenAppended('unread_messages_count', $this->merge([
                    'unread_messages_count' => $this->unread_messages_count,
                ])),
                'has_messages' => $this->hasMessages,
                // Relationships
                'avatar' => MediaResource::make($this->whenLoaded('avatar')),
                'account' => $this->whenLoaded('accountable', function () {
                    return match ($this->accountable_type) {
                        (new Mum)->getMorphClass() => MumResource::make($this->accountable),
                        (new StudentMidwife)->getMorphClass() => StudentMidwifeResource::make($this->accountable),
                        default => null
                    };
                }),
                'user_interests' => UserInterestResource::collection($this->whenLoaded('userInterests')),
            ]
        );

        if (array_key_exists('updated_notifications', $this->resource->getAttributes())) {
            $payload['updated_notifications'] = NotificationResource::collection($this->updated_notifications);
        }

        if ($this->resource->relationLoaded('subscriptions')) {
            $payload['subscribed'] = $this->resource->subscribed();
        }

        return $payload;
    }
}
