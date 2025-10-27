<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChannelRequestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'channel_id' => $this->channel_id,
            'sender_id' => $this->sender_id,
            'recipient_id' => $this->recipient_id,
            'accepted_at' => $this->accepted_at,
            'formatted_status' => $this->formatted_status,
        ];
    }
}
