<?php

namespace Appetiser\PreSigned\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class MimeTypeAllowed implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $allowedMimeTypes = config('appetiser.pre_signed.allowed_mime_types', []);

        if (array_search($value, $allowedMimeTypes) === false) {
            $fail("The {$value} MIME type is not supported.")->translate();
        }
    }
}
