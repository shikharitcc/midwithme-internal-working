<?php

namespace App\Http\Requests\Mums\Onboarding;

use Illuminate\Foundation\Http\FormRequest;

class GettingStartedRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'preferred_name' => 'nullable|string|max:20',
            'due_date' => 'required|date|date_format:Y-m-d',
        ];
    }

    public function messages(): array
    {
        return [
            'preferred_name.max' => 'Please keep your preferred name under 20 characters.',
        ];
    }
}
