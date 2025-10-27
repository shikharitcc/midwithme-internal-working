<?php

namespace Appetiser\Chat\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LinkPreviewResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'model_type' => $this->model_type,
            'model_id' => $this->model_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'title' => $this->title,
            'description' => $this->description,
            'image_url' => $this->image_url,
            'url' => $this->url,
            'type' => $this->type,
            'raw' => $this->raw,
        ];
    }
}
