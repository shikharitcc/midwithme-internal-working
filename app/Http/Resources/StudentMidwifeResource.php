<?php

namespace App\Http\Resources;

use App\Http\Resources\V2\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentMidwifeResource extends JsonResource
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
            'university' => $this->university,
            'about' => $this->about,
            'has_onboarding_avatar' => $this->has_onboarding_avatar,
            'has_onboarding_personal_details' => $this->has_onboarding_personal_details,
            'has_onboarding_hospital_and_location' => $this->has_onboarding_hospital_and_location,
            'has_onboarding_about' => $this->has_onboarding_about,
            'has_onboarding_interests' => $this->has_onboarding_interests,
            'has_onboarding_subscription' => $this->has_onboarding_subscription,
            'has_hospital_restriction' => $this->has_hospital_restriction,
            'can_travel_up_to_radius' => $this->can_travel_up_to_radius,
            'is_tutorial_navigation_done' => $this->is_tutorial_navigation_done,
            'completed_at' => $this->completed_at,
            'created_at' => $this->created_at,

            //relations
            'location' => LocationResource::make($this->whenLoaded('location')),
            'student_midwife_hospitals' => StudentMidwifeHospitalResource::collection($this->whenLoaded('studentMidwifeHospitals')),
            'account' => UserResource::make($this->whenLoaded('account')),
        ];
    }
}
