<?php

namespace Appetiser\Auth\Http\Requests;

use Appetiser\Auth\Rules\ValidPhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class GenerateOTPRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'phone_number' => ['required', new ValidPhoneNumber],
        ];
    }
}
