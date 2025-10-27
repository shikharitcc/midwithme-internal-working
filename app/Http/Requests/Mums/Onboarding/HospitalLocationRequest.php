<?php

namespace App\Http\Requests\Mums\Onboarding;

use App\Enums\DontKnowYetOption;
use App\Rules\LatitudeRule;
use App\Rules\LongitudeRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HospitalLocationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'birth_hospital_id' => [
                'nullable',
                Rule::when($this->birth_hospital_id != DontKnowYetOption::ID, 'exists:hospitals,id'),
            ],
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

            'is_home_birth' => ['boolean'],
            'home_birth_affiliated_hospital_id' => [
                'nullable',
                Rule::when($this->home_birth_affiliated_hospital_id != DontKnowYetOption::ID, 'exists:hospitals,id'),
            ],
        ];
    }
}
