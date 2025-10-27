<?php

namespace Appetiser\Auth\Http\Requests;

use Appetiser\Auth\Support\ValidatesPhone;
use Appetiser\Media\Rules\UnassignedMedia;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    use ValidatesPhone;

    public function rules(): array
    {
        $userId = $this->user()->id;

        return [
            'first_name' => ['sometimes', 'string', 'max:255'],
            'last_name' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'birthdate' => ['nullable', 'date'],
            'gender' => ['nullable', 'in:male,female'],
            'avatar' => ['nullable', new UnassignedMedia],
            'has_privacy_checked' => ['sometimes', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->explodeFullNameWhenExists();

        if ($this->phone_number) {
            $this->merge([
                'phone_number' => $this->cleanPhoneNumber($this->phone_number),
            ]);
        }
    }

    public function messages(): array
    {
        return [
            'first_name.sometimes' => 'First Name must not be empty.',
            'first_name.required' => 'First Name must not be empty.',
            'first_name.string' => 'First Name must not be empty.',
            'last_name.sometimes' => 'Last Name must not be empty.',
            'last_name.required' => 'Last Name must not be empty.',
            'last_name.string' => 'Last Name must not be empty.',
        ];
    }

    private function explodeFullNameWhenExists()
    {
        if (! $this->full_name || ($this->first_name && $this->last_name)) {
            return;
        }

        $nameParts = array_filter(explode(' ', trim($this->full_name)));

        if (count($nameParts) > 1) {
            $lastName = array_pop($nameParts);
            $firstName = implode(' ', $nameParts);
        } else {
            $lastName = '';
            $firstName = $nameParts[0];
        }

        $this->merge([
            'first_name' => $firstName,
            'last_name' => $lastName,
        ]);

    }
}
