<?php

namespace Appetiser\Auth\Http\Requests;

use Appetiser\Auth\Enums\Role;
use Appetiser\Auth\Rules\ValidEmailOrPhoneNumber;
use BenSampo\Enum\Rules\EnumValue;
use Illuminate\Foundation\Http\FormRequest;

class CheckUsernameRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'username' => ['required', new ValidEmailOrPhoneNumber],
            'role' => [
                'nullable',
                'string',
                new EnumValue(Role::class),
            ],
        ];
    }
}
