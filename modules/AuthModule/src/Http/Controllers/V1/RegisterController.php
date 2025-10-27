<?php

namespace Appetiser\Auth\Http\Controllers\V1;

use App\Services\HubSpotService;
use Appetiser\Auth\Actions\SendVerificationCode;
use Appetiser\Auth\Enums\Role;
use Appetiser\Auth\Enums\UsernameType;
use Appetiser\Auth\Http\Controllers\Controller;
use Appetiser\Auth\Http\Requests\RegisterUserRequest;
use Appetiser\Auth\Http\Resources\UserResource;
use Appetiser\Auth\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    public function __construct()
    {
        $this->middleware('guest');
        // rate limit per ip address default to 20 registration per minute
        $this->middleware('throttle:registration');
    }

    public function __invoke(RegisterUserRequest $request, SendVerificationCode $sendVerificationCode, HubSpotService $hubSpotService): JsonResponse
    {
        
        /** @var User $user */
        $user = resolve(config('auth.providers.users.model'));

        $user->fill($request->safe()->only(['first_name', 'last_name', 'email']));

        $user->has_privacy_checked = $request->boolean('has_privacy_checked');

        $usesEmailAuthentication = $request->has('email') && $request->has('password');

        $newAccessToken = DB::transaction(function () use ($user, $request, $sendVerificationCode, $usesEmailAuthentication, $hubSpotService) {

            $role = $request->input('role');
            $role = strtoupper($role);

            if ($usesEmailAuthentication) {
                $user->email = $request->input('email');
                $user->password = Hash::make($request->input('password'));
                $user->primary_username = UsernameType::EMAIL;
            } else {
                $user->phone_number = $request->input('phone_number');
                $user->primary_username = UsernameType::PHONE_NUMBER;
            }

            // HubSpot API call to create a contact
            if (config('services.hubspot.enabled')) {
                if ($existingContactId = $hubSpotService->getContactByEmail($request->input('email'))) {
                    $hubSpotService->updateContact([
                        'email' => $request->input('email'),
                        'sign_up_date' => now(),
                        'role' => $request->input('role')
                    ], $existingContactId);
                    $user->hubspot_contact_id = $existingContactId;
                } else {
                    $contactId = $hubSpotService->createContact([
                        'email' => $request->input('email'),
                        'sign_up_date' => now(),
                        'role' => $request->input('role')
                    ]);
                    $user->hubspot_contact_id = $contactId;
                }
            }

            $user->save();
            
            $accountable = $user->generateAccountable($role);
            
            $accountable->account()->save($user);
            
            $user->assignRole(Role::coerce($role)->value);
            
            $sendVerificationCode->execute($user);
            
            $newAccessToken = $user->createToken($request->header('user-agent', config('app.name')));
            
            return $newAccessToken;
        });

        return $this->respondWithToken($newAccessToken->plainTextToken, new UserResource($user));
    }
}
