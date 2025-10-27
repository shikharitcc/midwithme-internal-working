<?php

namespace Appetiser\Auth\Http\Requests\AccountSettings;

use Appetiser\Auth\Models\User;
use Appetiser\Auth\Rules\UniquePhoneNumber;
use Appetiser\Auth\Rules\ValidPhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

class ChangePhoneNumberRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'phone_number' => [
                'required',
                new ValidPhoneNumber,
                new UniquePhoneNumber(User::withBlocked()),
            ],
        ];
    }
}
