<?php

namespace Appetiser\PreSigned\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompleteMultipartSignedUploadRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'parts' => 'required|array',
            'parts.*.PartNumber' => 'required|integer',
            'parts.*.ETag' => 'required',
            'media_id' => 'required|exists:media,id',
            'upload_id' => 'required|string',
        ];
    }
}
