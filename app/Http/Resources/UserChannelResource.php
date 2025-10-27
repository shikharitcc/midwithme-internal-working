<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserChannelResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $payload = [
            'id' => $this->id,
            'channel_id' => $this->channel_name_id,
        ];

        if (array_key_exists('event', $this->resource->getAttributes())) {
            $payload['event'] = $this->event;
        }

        if (array_key_exists('subject', $this->resource->getAttributes())) {
            $payload['subject'] = $this->subject;
        }

        return $payload;
    }
}
