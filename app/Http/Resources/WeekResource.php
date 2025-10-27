<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WeekResource extends JsonResource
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
            'name' => $this->name,
            'week_no' => $this->week_no,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            //relationships
            'trimester' => TrimesterResource::make($this->whenLoaded('trimester')),
            'checklists' => ChecklistResource::collection($this->whenLoaded('checklists')),

            //additional data
            'completed_checklist' => $this->when($this->whenLoaded('completed_checklist'), fn () => $this->completed_checklist),
            'total_checklist' => $this->when($this->whenLoaded('total_checklist'), fn () => $this->total_checklist),
        ];
    }
}
