<?php

namespace Appetiser\Auth\Rules;

use Appetiser\Auth\Models\User;
use Illuminate\Contracts\Validation\Rule;

class UsernameExist implements Rule
{
    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     */
    public function passes($attribute, $value): bool
    {
        $exist = User::hasUsername($value)->count();

        return (bool) $exist;
    }

    public function message(): string
    {
        return trans('auth::validation.email_not_found');
    }
}
