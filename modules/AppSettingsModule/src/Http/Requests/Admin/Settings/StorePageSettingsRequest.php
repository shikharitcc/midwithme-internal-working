<?php

namespace Appetiser\AppSettings\Http\Requests\Admin\Settings;

use Appetiser\AppSettings\Enums\Pages;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePageSettingsRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(Pages::getValues())],
            'content' => ['required', 'string'],
        ];
    }
}
