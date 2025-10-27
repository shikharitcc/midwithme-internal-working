<?php

namespace App\Http\Resources;

use App\Http\Resources\V2\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserInterestResource extends JsonResource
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
            'user_id' => $this->user_id,
            'interest_id' => $this->interest_id,
            'user' => UserResource::make($this->whenLoaded('user')),
            'interest' => InterestResource::make($this->whenLoaded('interest')),
        ];

        if (array_key_exists('is_interest_matched', $this->resource->getAttributes())) {
            $payload['is_interest_matched'] = (bool) $this->is_interest_matched;
        }

        return $payload;
    }
}
