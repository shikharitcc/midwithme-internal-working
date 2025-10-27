<?php

namespace Appetiser\AppSettings\Http\Requests\Admin;

use Appetiser\AppSettings\Enums\UpgradeType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAppVersionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'upgrade_guide' => [
                'required',
                Rule::in(UpgradeType::getValues()),
            ],
            'title' => [
                'nullable',
            ],
            'message' => [
                'nullable',
            ],
            'store_url' => [
                'nullable',
            ],
        ];
    }
}
