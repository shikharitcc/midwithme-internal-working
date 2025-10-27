<?php

namespace Appetiser\Auth\Http\Controllers\V1;

use App\Events\LogActivity;
use App\Models\Mum;
use App\Models\StudentMidwife;
use App\Models\WhitelistEmail;
use Appetiser\Auth\Enums\ErrorCodes;
use Appetiser\Auth\Http\Controllers\Controller;
use Appetiser\Auth\Http\Requests\LoginRequest;
use Appetiser\Auth\Http\Resources\UserResource;
use Appetiser\Auth\Models\LoginAttempt;
use Appetiser\Auth\Models\User;
use Appetiser\Auth\Support\ValidatesEmail;
use Appetiser\Auth\Support\ValidatesPhone;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\NewAccessToken;
use Spatie\QueryBuilder\QueryBuilder;

class AuthController extends Controller
{
    use ValidatesEmail;
    use ValidatesPhone;

    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    public function __construct()
    {
        $this->middleware('auth', ['except' => ['login']]);
        $this->middleware('throttle:60,1', ['except' => ['me']]);
    }

    public function login(LoginRequest $request)
    {

        $ipAddress = $request->ip();

        $isAppBetaProduction = config('app.beta_production');

        // Check if the user has too many failed login attempts
        $loginAttempt = new LoginAttempt([
            'username' => $request->validated('username'),
            'ip_address' => $ipAddress,
        ]);

        if ($loginAttempt->hasTooManyAttempts()) {
            return $this->respondWithError(ErrorCodes::ACCOUNT_BLOCKED, Response::HTTP_TOO_MANY_REQUESTS);
        }

        /** @var User */
        $user = resolve(config('auth.providers.users.model'))
            ->with('avatar')
            ->withBlocked()
            ->hasUsername($request->input('username'))
            ->first();

        $whitelistedEmail = WhitelistEmail::where('email', $request->input('username'))->first();

        if (! $user) {
            $loginAttempt->save(); // Save a new failed login attempt

            return $this->respondWithError(ErrorCodes::INVALID_CREDENTIALS, Response::HTTP_UNAUTHORIZED);
        }

        if ($isAppBetaProduction && $whitelistedEmail && $whitelistedEmail->isBlocked()) {
            return $this->respondWithError(ErrorCodes::ACCOUNT_BLOCKED, Response::HTTP_UNAUTHORIZED);
        }

        if ($user->isBlocked()) {
            return $this->respondWithError(ErrorCodes::ACCOUNT_BLOCKED, Response::HTTP_UNAUTHORIZED);
        }

        if ($user->isEmailPrimary() && $this->isPhone($request->input('username'))) {
            return $this->respondWithError(ErrorCodes::AUTHENTICATION_EMAIL_REQUIRED, Response::HTTP_UNAUTHORIZED);
        }

        if ($user->isPhonePrimary() && $this->isEmail($request->input('username'))) {
            return $this->respondWithError(
                ErrorCodes::AUTHENTICATION_PHONE_NUMBER_REQUIRED,
                Response::HTTP_UNAUTHORIZED
            );
        }

        if (! $request->has('password') && ! $request->has('otp')) {
            return $this->respondWithError(ErrorCodes::AUTHENTICATION_REQUIRED, Response::HTTP_UNAUTHORIZED);
        }

        if ($request->has('password') && ! Hash::check($request->input('password'), $user->password)) {
            $loginAttempt->save(); // Save a new failed login attempt

            return $this->respondWithError(ErrorCodes::INVALID_CREDENTIALS, Response::HTTP_UNAUTHORIZED);
        }

        if ($request->has('otp')) {
            // Invalidate the one time password once it is valid, else return an invalid otp error.
            if (! $user->invalidateIfValidOneTimePassword($request->input('otp'))) {
                return $this->respondWithError(ErrorCodes::INVALID_ONE_TIME_PASSWORD, Response::HTTP_UNAUTHORIZED);
            }
        }

        // check if the user use email to login
        // disable for now
        // if ($user->email == $data['username']) {
        //     // check if email is verified
        //     if (!$user->isEmailVerified()) {
        //         return $this->respondWithError(ErrorCodes::UNVERIFIED_EMAIL, 401);
        //     }
        // } else {
        //     // check if phone number is verified
        //     if (!$user->isPhoneNumberVerified()) {
        //         return $this->respondWithError(ErrorCodes::UNVERIFIED_PHONE_NUMBER, 401);
        //     }
        // }

        // If the login is successful, reset the failed login attempts
        LoginAttempt::where('username', $request->validated('username'))
            ->where('ip_address', $ipAddress)
            ->delete();

        /** @var NewAccessToken $newAccessToken */
        $newAccessToken = $user->createToken($request->header('user-agent'));

        event(new LogActivity($user, $request->path(), $request->method()));

        return $this->respondWithToken($newAccessToken->plainTextToken, UserResource::make($user));
    }

    public function me(): UserResource
    {
        $authUser = auth()->user();

        $user = QueryBuilder::for(User::class)
            ->with('subscriptions');

        if ($authUser->accountable_type == (new Mum)->getMorphClass()) {
            $user = $user->allowedIncludes([
                'avatar',
                'userInterests.interest',
                'accountable.currentMumPregnancy.birthHospital',
                'accountable.currentMumPregnancy.homeBirthAffiliatedHospital',
                'accountable.location',
            ]);
        } elseif ($authUser->accountable_type == (new StudentMidwife)->getMorphClass()) {
            $user = $user->allowedIncludes([
                'avatar',
                'userInterests.interest',
                'accountable.studentMidwifeHospitals.hospital',
                'accountable.location',
            ]);
        }

        $user = $user->find($authUser->id);

        return UserResource::make($user);
    }

    public function logout(): JsonResponse
    {
        auth()->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Successfully logged out']);
    }
}
