<?php

namespace App\Http\Resources;

use App\Http\Resources\V2\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MumResource extends JsonResource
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
            'about' => $this->about,
            'has_onboarding_personal_details' => $this->has_onboarding_personal_details,
            'has_onboarding_avatar' => $this->has_onboarding_avatar,
            'has_onboarding_about' => $this->has_onboarding_about,
            'has_onboarding_hospital_and_location' => $this->has_onboarding_hospital_and_location,
            'has_onboarding_interests' => $this->has_onboarding_interests,
            'is_checklist_shared' => $this->is_checklist_shared,
            'is_tutorial_navigation_done' => $this->is_tutorial_navigation_done,
            'completed_at' => $this->completed_at,
            'created_at' => $this->created_at,
        ];

        if ($this->resource->relationLoaded('mumPairRequests')) {
            $payload['is_paired'] = $this->is_paired;
        }

        // Relationships
        $payload['location'] = LocationResource::make($this->whenLoaded('location'));
        $payload['mum_pregnancy'] = MumPregnancyResource::make($this->whenLoaded('currentMumPregnancy'));
        $payload['account'] = UserResource::make($this->whenLoaded('account'));
        $payload['mum_pair_request'] = MumPairRequestResource::make($this->whenLoaded('mumPairRequest'));
        $payload['mum_pair_requests'] = MumPairRequestResource::collection($this->whenLoaded('mumPairRequests'));
        $payload['accepted_mum_pair_request'] = MumPairRequestResource::make($this->whenLoaded('acceptedMumPairRequest'));

        return $payload;
    }
}
