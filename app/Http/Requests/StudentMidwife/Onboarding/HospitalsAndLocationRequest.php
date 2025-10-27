<?php

namespace App\Http\Requests\StudentMidwife\Onboarding;

use App\Rules\LatitudeRule;
use App\Rules\LongitudeRule;
use Illuminate\Foundation\Http\FormRequest;

class HospitalsAndLocationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'hospital_ids' => ['nullable', 'max:10'],
            'hospital_ids.*' => ['exists:hospitals,id'],
            'location' => ['required', 'array'],
            'location.address' => ['required', 'string'],
            'location.place_id' => ['required', 'string'],
            'location.longitude' => ['required', new LongitudeRule],
            'location.latitude' => ['required', new LatitudeRule],

            'location.line1' => ['nullable', 'string'],
            'location.line2' => ['nullable', 'string'],
            'location.city' => ['nullable', 'string'],
            'location.state' => ['nullable', 'string'],
            'location.postal_code' => ['nullable', 'string'],

            'has_hospital_restriction' => ['boolean'],
            'can_travel_up_to_radius' => ['nullable', 'integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'hospital_ids.max' => 'You can only select up to 10 hospitals.',
        ];
    }
}
