<?php

namespace Appetiser\Auth\Http\Requests;

use Appetiser\Auth\Rules\UsernameExist;
use Appetiser\Auth\Rules\ValidEmailOrPhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class ForgotPasswordRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'username' => ['required', 'bail', new ValidEmailOrPhoneNumber, 'bail', new UsernameExist],
        ];
    }
}
