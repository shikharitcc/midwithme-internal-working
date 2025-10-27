<?php

namespace Appetiser\Auth\Http\Requests;

use Appetiser\Auth\Rules\UsernameExist;
use Appetiser\Auth\Rules\ValidEmailOrPhoneNumber;
use Appetiser\Auth\Rules\ValidResetPasswordToken;
use Illuminate\Foundation\Http\FormRequest;

class CheckResetPasswordTokenRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'username' => ['required', new ValidEmailOrPhoneNumber, new UsernameExist],
            'token' => ['required', 'bail', new ValidResetPasswordToken($this->get('username'))],
        ];
    }

    public function messages(): array
    {
        return [
            'email.exists' => trans('auth::passwords.user_password_reset'),
            'password' => trans('auth::passwords.password'),
        ];
    }
}
