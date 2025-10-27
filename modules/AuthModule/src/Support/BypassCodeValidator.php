<?php

namespace Appetiser\Auth\Support;

use App\Models\VerificationCodeBypasser;

trait BypassCodeValidator
{
    public function isUsingBypassCode(?string $code, ?string $email = null, int $digits = 5): bool
    {
        $verificationCodeBypasser = VerificationCodeBypasser::whereEmail($email)->first();

        return (config('appetiser.auth.use_bypass_code') === true && $code === str_pad('0', $digits, '0')) || ($verificationCodeBypasser && $code === str_pad('0', $digits, '0'));
    }
}
