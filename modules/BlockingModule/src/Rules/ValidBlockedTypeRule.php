<?php

namespace Appetiser\Blocking\Rules;

use App\Support\Models;
use Appetiser\Blocking\Models\Interfaces\Blockable;
use Illuminate\Contracts\Validation\InvokableRule;

class ValidBlockedTypeRule implements InvokableRule
{
    public function __invoke($attribute, $value, $fail)
    {
        $blockedClass = Models::getModelFromAlias($value);

        if (! class_exists($blockedClass)) {
            $fail('Invalid blocked_type.');

            return;
        }

        if (! (new $blockedClass instanceof Blockable)) {
            $fail('Invalid blocked_type.');
        }
    }
}
