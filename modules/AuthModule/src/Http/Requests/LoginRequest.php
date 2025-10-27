<?php

namespace Appetiser\Auth\Http\Requests;

use Appetiser\Auth\Rules\ValidEmailOrPhoneNumber;
use Appetiser\Auth\Support\ValidatesEmail;
use Appetiser\Auth\Support\ValidatesPhone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LoginRequest extends FormRequest
{
    use ValidatesEmail;
    use ValidatesPhone;

    public function rules(): array
    {
        return [
            'username' => ['required', new ValidEmailOrPhoneNumber],
            'password' => [
                'bail',
                Rule::requiredIf($this->isEmail($this->get('username'))),
            ],
            'otp' => [
                'bail',
                Rule::requiredIf(
                    $this->isPhone($this->get('username')) &&
                    ! config('appetiser.auth.use_bypass_code')
                ),
            ],
        ];
    }
}
