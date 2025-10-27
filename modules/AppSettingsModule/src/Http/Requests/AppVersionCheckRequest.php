<?php

namespace Appetiser\AppSettings\Http\Requests;

use Appetiser\AppSettings\Enums\Platform;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AppVersionCheckRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'platform' => ['required', Rule::in(Platform::getValues())],
            'version' => 'required',
        ];
    }
}
