<?php

namespace App\Http\Resources;

use Appetiser\Chat\Http\Resources\ChannelResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MumPairRequestResource extends JsonResource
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
            'channel_id' => $this->channel_id,
            'mum_id' => $this->mum_id,
            'student_midwife_id' => $this->student_midwife_id,
            'accepted_at' => $this->accepted_at,
            'declined_at' => $this->declined_at,
            'unpaired_at' => $this->unpaired_at,
            'formatted_status' => $this->formatted_status,
            'is_paired' => $this->is_paired,
            'is_pending' => $this->is_pending,
            'mum' => MumResource::make($this->whenLoaded('mum')),
            'student_midwife' => StudentMidwifeResource::make($this->whenLoaded('studentMidwife')),
            'channel' => ChannelResource::make($this->whenLoaded('channel')),
        ];
    }
}
