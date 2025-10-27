<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChecklistMumResource extends JsonResource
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
            // Relationships
            'done_at' => $this->whenPivotLoaded('mum_checklists', function () {
                return $this->pivot->done_at;
            }),
        ];
    }
}
