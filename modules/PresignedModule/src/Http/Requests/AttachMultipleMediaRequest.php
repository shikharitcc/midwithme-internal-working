<?php

namespace Appetiser\PreSigned\Http\Requests;

use Appetiser\PreSigned\Rules\MediaAvailable;
use Illuminate\Foundation\Http\FormRequest;

class AttachMultipleMediaRequest extends FormRequest
{
    const MEDIA_ID = 'media_id';

    const MEDIA_IDS = 'media_ids';

    public function rules()
    {
        return [
            static::MEDIA_ID => ['bail', 'sometimes', 'required', 'exists:media,id', new MediaAvailable($this)],
            static::MEDIA_IDS => ['bail', 'required_without:media_id', 'array', new MediaAvailable($this)],
            static::MEDIA_IDS.'.*' => 'exists:media,id',
        ];
    }
}
