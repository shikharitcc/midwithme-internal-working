<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ChecklistResource extends JsonResource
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
            'to_do' => $this->to_do,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,

            //relationships
            'done_at' => $this->whenPivotLoaded('mum_checklists', function () {
                return $this->pivot->done_at;
            }),
            //            'done_at'=> $this->when($this->mums),
            'week' => WeekResource::make($this->whenLoaded('week')),
            'mums' => ChecklistMumResource::collection($this->whenLoaded('mums')),
        ];
    }
}
