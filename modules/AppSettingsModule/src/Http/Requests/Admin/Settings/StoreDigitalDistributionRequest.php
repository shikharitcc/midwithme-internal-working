<?php

namespace Appetiser\AppSettings\Http\Requests\Admin\Settings;

use Appetiser\AppSettings\Enums\Platform;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDigitalDistributionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'platform' => ['required', 'string', Rule::in(Platform::getValues())],
            'store_url' => ['nullable'],
        ];
    }
}
