<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentMidwifeHospitalResource extends JsonResource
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
            'student_midwife_id' => $this->student_midwife_id,
            'hospital_id' => $this->hospital_id,
            'student_midwife' => StudentMidwifeResource::make($this->whenLoaded('studentMidwife')),
            'hospital' => HospitalResource::make($this->whenLoaded('hospital')),
        ];

        if (array_key_exists('is_hospital_matched', $this->resource->getAttributes())) {
            $payload['is_hospital_matched'] = (bool) $this->is_hospital_matched;
        }

        return $payload;
    }
}
