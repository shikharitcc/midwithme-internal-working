<?php

namespace Appetiser\Payment\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PayoutRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'amount' => ['required', 'numeric'],
            'currency' => ['required', 'string'],
            'connected_account_id' => ['required', 'string'],
        ];
    }
}
