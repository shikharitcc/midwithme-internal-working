<?php

namespace Appetiser\Payment\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TopUpRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'amount' => ['required', 'numeric'],
            'currency' => ['required', 'string'],
            'source' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
        ];
    }
}
