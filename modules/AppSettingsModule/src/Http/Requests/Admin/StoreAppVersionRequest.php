<?php

namespace Appetiser\AppSettings\Http\Requests\Admin;

use Appetiser\AppSettings\Enums\Platform;
use Appetiser\AppSettings\Enums\UpgradeType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAppVersionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'platform' => ['required', Rule::in(Platform::getValues())],

            'version' => [
                'required',
                Rule::unique('app_versions', 'version')->where('platform', $this->get('platform')),
            ],

            'upgrade_guide' => ['required', Rule::in(UpgradeType::getValues())],
            'title' => 'nullable',
            'message' => 'nullable',
            'store_url' => 'nullable',
        ];
    }
}
