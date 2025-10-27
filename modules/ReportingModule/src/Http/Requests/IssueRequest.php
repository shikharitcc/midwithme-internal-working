<?php

namespace Appetiser\Reporting\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IssueRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'subject' => ['required'],
            'description' => ['nullable', 'string'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['image'],
            'media_id' => ['nullable', 'exists:media,id'],
            'media_ids' => ['nullable', 'array'],
            'media_ids.*' => ['exists:media,id'],
        ];
    }
}
