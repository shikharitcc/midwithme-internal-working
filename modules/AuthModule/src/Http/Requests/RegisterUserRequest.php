<?php

namespace Appetiser\Auth\Http\Requests;

use App\Enums\UserType;
use Appetiser\Auth\Models\User;
use Appetiser\Auth\Rules\UniquePhoneNumber;
use Appetiser\Auth\Rules\ValidPhoneNumber;
use Appetiser\Auth\Support\BypassCodeValidator;
use Appetiser\Auth\Support\OneTimePassword\InteractsWithOneTimePassword;
use Appetiser\Auth\Support\ValidatesPhone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Validator;

class RegisterUserRequest extends FormRequest
{
    use BypassCodeValidator;
    use InteractsWithOneTimePassword;
    use ValidatesPhone;

    protected $stopOnFirstFailure = false;

    public function rules(): array
    {
        $isAppBetaProduction = config('app.beta_production');

        return [
            'email' => [
                Rule::requiredIf(! $this->has('phone_number')),
                'bail',
                'email',
                'max:255',
                'unique:users',
                Rule::when($isAppBetaProduction, Rule::exists('whitelist_emails', 'email')),
            ],
            'phone_number' => [
                Rule::requiredIf(! $this->has('email')),
                'bail',
                'nullable',
                new ValidPhoneNumber,
                new UniquePhoneNumber(User::withBlocked()),
            ],
            'first_name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],
            'last_name' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],
            'password' => [
                Rule::requiredIf($this->has('email')),
                'string',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],
            'otp' => [
                Rule::requiredIf(
                    $this->has('phone_number') &&
                    filled($this->input('phone_number')) &&
                    ! config('appetiser.auth.use_bypass_code')
                ),
                'string',
                'max:5',
            ],
            'role' => [
                'required',
                Rule::in(UserType::values()),
            ],
            'has_privacy_checked' => ['sometimes', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->phone_number) {
            $this->merge([
                'phone_number' => $this->cleanPhoneNumber($this->phone_number),
            ]);
        }
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            if ($this->has('otp')) {
                $otp = $this->get('otp');
                $phoneNumber = $this->uncleanPhoneNumber($this->get('phone_number'));
                if (! $this->isUsingBypassCode($otp) && ! $this->hasValidOneTimePassword($phoneNumber, $otp)) {
                    $validator->errors()->add('otp', 'The one time password is invalid');
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'first_name.sometimes' => 'First Name must not be empty.',
            'first_name.required' => 'First Name must not be empty.',
            'first_name.string' => 'First Name must not be empty.',
            'last_name.sometimes' => 'Last Name must not be empty.',
            'last_name.required' => 'Last Name must not be empty.',
            'last_name.string' => 'Last Name must not be empty.',
            'email.unique' => 'Email is already linked to a registered account.',
            'email.exists' => 'This email is not registered for beta testing. Please try again.',
        ];
    }
}
