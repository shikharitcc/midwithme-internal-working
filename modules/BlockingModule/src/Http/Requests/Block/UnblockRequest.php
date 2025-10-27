<?php

namespace Appetiser\Blocking\Http\Requests\Block;

use Appetiser\Blocking\Rules\ValidBlockedTypeRule;
use Illuminate\Foundation\Http\FormRequest;

class UnblockRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'blocked_id' => [
                'required',
                'integer',
            ],
            'blocked_type' => [
                'required',
                'string',
                new ValidBlockedTypeRule,
            ],
        ];
    }
}
