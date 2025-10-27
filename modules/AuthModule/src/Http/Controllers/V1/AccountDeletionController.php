<?php

namespace Appetiser\Auth\Http\Controllers\V1;

use Appetiser\Auth\Http\Controllers\Controller;
use Appetiser\Auth\Http\Requests\AccountDeletionConfirmRequest;
use Appetiser\Auth\Http\Requests\AccountDeletionRequest;
use Appetiser\Auth\Mail\AccountDeletion;
use Appetiser\Auth\Models\User;
use Appetiser\Auth\Support\Helper;
use Appetiser\Auth\Support\OneTimePassword\InteractsWithOneTimePassword;
use Illuminate\Support\Facades\Mail;

class AccountDeletionController extends Controller
{
    use InteractsWithOneTimePassword;

    public function store(AccountDeletionRequest $request)
    {
        if (Helper::isEmail($request->username)) {
            $user = User::hasUsername($request->username)->firstOrFail();
            Mail::to($user->email)->send(new AccountDeletion($user->email));

            return response()->json([
                'message' => 'Account deletion email sent.',
            ]);
        }

        $this->sendOneTimePassword($request->username);

        return response()->json([
            'message' => 'Account deletion OTP sent.',
            'phone_number' => $request->username,
            'otp_required' => true,
        ]);
    }

    public function confirm(AccountDeletionConfirmRequest $request)
    {
        $user = User::where('phone_number', $request->phone_number)->firstOrFail();
        $validOtp = $this->hasValidOneTimePassword($user->phone_number, $request->input('otp'));

        if (! $validOtp) {
            return response()->json([
                'message' => 'Invalid OTP.',
                'errors' => ['otp' => ['Invalid OTP.']],
            ], 422);
        }

        $user->delete();

        return response()->json([
            'message' => 'Account deleted.',
        ]);
    }
}
