<?php

namespace Appetiser\Notification\Http\Resources;

use App\Support\Models;
use Appetiser\Auth\Http\Resources\UserResource;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use ReflectionClass;

class NotificationResource extends JsonResource
{
    public function toArray($request): array
    {
        $type = (new ReflectionClass($this->type))->getShortName();
        $type = Str::of($type)->snake()->value();

        return [
            'id' => $this->id,
            'type' => $type,
            'notifiable_id' => $this->notifiable_id,
            'actor_id' => Arr::get($this->data, 'actor_id'),
            'message' => Arr::get($this->data, 'message'),
            'url' => Arr::get($this->data, 'url'),
            'button_text' => $this->button_text,
            'read_at' => $this->read_at,
            'read' => (bool) $this->read_at,
            'created_at' => $this->created_at,
            'notifiable' => UserResource::make($this->whenLoaded('notifiable')),
            'actor' => UserResource::make($this->whenLoaded('actor')),
            'subject' => $this->whenLoaded('subject', function () {
                return Models::getResource($this->subject);
            }),
        ];
    }
}
