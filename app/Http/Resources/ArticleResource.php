<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $image = $this->thumbnail;
        $expires = now()->addMinutes(30);

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'image' => [
                'thumb' => $image?->getTemporaryUrl($expires, 'thumb')
                              ?? $image?->getTemporaryUrl($expires),

                'preview' => $image?->getTemporaryUrl($expires, 'preview')
                              ?? $image?->getTemporaryUrl($expires),

                'large' => $image?->getTemporaryUrl($expires, 'large')
                              ?? $image?->getTemporaryUrl($expires),

                'full' => $image?->getTemporaryUrl($expires),
            ],
            'link' => $this->link,
            'user_type' => $this->user_type,
            'access_level' => $this->access_level,
            'category' => $this->category,
        ];
    }
}
