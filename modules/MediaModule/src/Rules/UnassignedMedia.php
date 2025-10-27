<?php

namespace Appetiser\Media\Rules;

use Appetiser\Media\Models\Media;
use Illuminate\Contracts\Validation\Rule;

class UnassignedMedia implements Rule
{
    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     */
    public function passes($attribute, $value): bool
    {
        return Media::OnlyUnassigned()->whereKey($value)->exists();
    }

    public function message(): string
    {
        return 'The :attribute is invalid.';
    }
}
