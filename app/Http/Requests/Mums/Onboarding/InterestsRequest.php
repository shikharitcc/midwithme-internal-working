<?php

namespace App\Http\Requests\Mums\Onboarding;

use Illuminate\Foundation\Http\FormRequest;

class InterestsRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'interest_ids' => ['required', 'array'],
            'interest_ids.*' => ['required', 'exists:interests,id'],
        ];
    }
}
