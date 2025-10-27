<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MumChecklistResource extends JsonResource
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
            'mum_id' => $this->mum_id,
            'checklist_id' => $this->checklist_id,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'done_at' => $this->done_at,
        ];
    }
}
