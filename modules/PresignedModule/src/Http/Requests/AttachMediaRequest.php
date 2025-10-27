<?php

namespace Appetiser\PreSigned\Http\Requests;

use Appetiser\PreSigned\Rules\MediaAvailable;
use Illuminate\Foundation\Http\FormRequest;

class AttachMediaRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules()
    {
        return [
            'media_id' => ['bail', 'required', 'exists:media,id', new MediaAvailable($this)],
        ];
    }
}
