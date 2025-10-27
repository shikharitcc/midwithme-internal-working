<?php

namespace Appetiser\Chat\Http\Resources;

use App\Support\Models;
use Appetiser\Media\Http\Resources\MediaResource;
use Illuminate\Http\Resources\Json\JsonResource;

class MessageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'sender_type' => $this->sender_type,
            'sender_id' => $this->sender_id,
            'type' => $this->type,
            'data' => $this->data,
            'formatted_data' => $this->formatted_data,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'deleted_at' => $this->deleted_at,
            'formatted_created_at' => $this->formatted_created_at,
            'formatted_updated_at' => $this->formatted_updated_at,
            'is_read' => $this->is_read,
            'is_only_shown_to_sender' => $this->is_only_shown_to_sender,
            'is_only_shown_to_recipient' => $this->is_only_shown_to_recipient,
            'sender' => $this->whenLoaded('sender', function () {
                return Models::getResource($this->sender);
            }),

            // Relationship
            'attachments' => MediaResource::collection($this->whenLoaded('attachments')),
            'link_preview' => LinkPreviewResource::make($this->whenLoaded('linkPreview')),
        ];
    }
}
