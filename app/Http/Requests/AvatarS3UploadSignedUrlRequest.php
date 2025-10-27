<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AvatarS3UploadSignedUrlRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'file_name' => [
                'required',
            ],
            'mime_type' => [
                'required',
                Rule::in([
                    'image/jpeg',
                    'image/png',
                    'image/heic',
                    'image/webp',
                ]),
            ],
            'size' => [
                'required',
                'numeric',
                'max:20000000',
            ],
            'parts' => [
                Rule::requiredIf($this->has('multipart') && $this->multipart),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'size.max' => 'The file is too large. Please upload a file smaller than 20MB.',
        ];
    }
}
