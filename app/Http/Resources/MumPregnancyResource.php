<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MumPregnancyResource extends JsonResource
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
            'mum_id' => $this->mum_id,
            'birth_hospital_id' => $this->birth_hospital_id,
            'dont_know_birth_hospital' => $this->dont_know_birth_hospital,
            'is_home_birth' => $this->is_home_birth,
            'home_birth_affiliated_hospital_id' => $this->home_birth_affiliated_hospital_id,
            'dont_know_home_birth_affiliated_hospital' => $this->dont_know_home_birth_affiliated_hospital,
            'labor_due_date' => $this->labor_due_date,
            'current_pregnancy_week' => $this->current_pregnancy_week,
            'average_pregnancy_weeks' => $this->average_pregnancy_weeks,
            'pregnancy_week_progress' => $this->pregnancy_week_progress,
            'date_conceived' => $this->date_conceived,
            'created_at' => $this->created_at,
        ];

        if (array_key_exists('is_birth_hospital_matched', $this->resource->getAttributes())) {
            $payload['is_birth_hospital_matched'] = (bool) $this->is_birth_hospital_matched;
        }

        if (array_key_exists('is_home_birth_affiliated_hospital_matched', $this->resource->getAttributes())) {
            $payload['is_home_birth_affiliated_hospital_matched'] = (bool) $this->is_home_birth_affiliated_hospital_matched;
        }

        if ($this->resource->relationLoaded('birthHospital') || $this->resource->relationLoaded('homeBirthAffiliatedHospital')) {
            $payload['primary_hospital'] = HospitalResource::make($this->primary_hospital);
        }

        $payload['birth_hospital'] = HospitalResource::make($this->whenLoaded('birthHospital'));
        $payload['home_birth_affiliated_hospital'] = HospitalResource::make($this->whenLoaded('homeBirthAffiliatedHospital'));

        return $payload;
    }
}
