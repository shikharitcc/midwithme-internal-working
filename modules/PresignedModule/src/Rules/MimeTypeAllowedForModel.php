<?php

namespace Appetiser\PreSigned\Rules;

use App\Support\Models;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class MimeTypeAllowedForModel implements ValidationRule
{
    private $model;

    public function __construct(
        private ?string $modelAlias = null
    ) {
        $this->model = $modelAlias ? Models::getModelFromAlias($modelAlias) : null;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! $this->model) {
            return;
        }

        $allowedModelMimeTypes = config('appetiser.pre_signed.allowed_model_mime_types', []);
        $allowedMimeTypes = data_get($allowedModelMimeTypes, $this->model, []);

        if (array_search($value, $allowedMimeTypes) === false) {
            $fail("The {$attribute} is not supported for {$this->modelAlias}.")->translate();
        }
    }
}
