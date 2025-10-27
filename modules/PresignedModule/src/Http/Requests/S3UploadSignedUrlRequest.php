<?php

namespace Appetiser\PreSigned\Http\Requests;

use Appetiser\PreSigned\Rules\MimeTypeAllowed;
use Appetiser\PreSigned\Rules\MimeTypeAllowedForModel;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class S3UploadSignedUrlRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'file_name' => 'required',
            'mime_type' => [
                'required',
                $this->validateMimeType(),
            ],
            'size' => 'required|numeric',
            'parts' => [
                Rule::requiredIf($this->has('multipart') && $this->multipart),
            ],
        ];
    }

    private function validateMimeType(): ValidationRule
    {
        return $this->has('model') ? new MimeTypeAllowedForModel($this->model) : new MimeTypeAllowed;
    }
}
