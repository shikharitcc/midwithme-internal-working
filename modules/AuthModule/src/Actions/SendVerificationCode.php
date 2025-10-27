<?php

namespace Appetiser\Auth\Actions;

use Appetiser\Auth\Models\User;
use Appetiser\Auth\Notifications\VerifyEmail;
use Appetiser\Auth\Notifications\VerifyPhoneNumber;
use Appetiser\Auth\Support\OneTimePassword\InteractsWithOneTimePassword;
use Illuminate\Support\Facades\Cache;

class SendVerificationCode
{
    use InteractsWithOneTimePassword;

    public User $user;

    private bool $regenerate;

    public function execute(User $user, ?string $via = null, bool $regenerate = false): void
    {
        $this->user = $user;

        if ($regenerate) {
            $this->user->regenerateVerificationCode($via);
        }

        if ($via == 'email') {
            $this->sendCodeViaEmail();
        } elseif ($via == 'phone_number') {
            $this->sendCodeViaPhoneNumber();
        } else {
            if (! empty($this->user->email)) {
                $this->sendCodeViaEmail();
            } elseif (! empty($this->user->phone_number)) {
                $this->sendCodeViaPhoneNumber();
            }
        }
    }

    private function sendCodeViaEmail(): void
    {
        if (! $this->user->isEmailVerified()) {
            $this->setCodeExpiration('email', $this->user->email_verification_code, config('appetiser.auth.verification_code_expiration'));
            $this->user->notify(new VerifyEmail);
        }
    }

    private function sendCodeViaPhoneNumber(): void
    {
        if (! $this->user->isPhoneNumberVerified()) {
            $this->setCodeExpiration('phone_number', $this->user->phone_number_verification_code, config('appetiser.auth.verification_code_expiration'));
            $this->user->notify(new VerifyPhoneNumber);
        }
    }

    /**
     * Set expiration minutes for the code sent to an email or phone for verification
     */
    private function setCodeExpiration(string $via, string $code, int $expirationMinutes): void
    {
        $expiresAt = now()->addSeconds($expirationMinutes);
        $identifier = $this->user->getKey().':'.$via.':verification';

        Cache::put($identifier, $code, $expiresAt);
    }
}
