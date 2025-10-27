<?php

namespace App\Http\Controllers\Api\V1\Mums;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mums\Onboarding\AboutRequest;
use App\Http\Requests\Mums\Onboarding\GettingStartedRequest;
use App\Http\Requests\Mums\Onboarding\HospitalLocationRequest;
use App\Http\Requests\Mums\Onboarding\InterestsRequest;
use App\Http\Requests\StudentMidwife\Onboarding\UploadAvatarRequest;
use App\Models\Mum;
use App\Services\HubSpotService;
use Appetiser\Auth\Http\Resources\UserResource;
use Appetiser\Auth\Models\User;
use Appetiser\Media\Enums\MediaCollectionType;
use Appetiser\Media\Http\Resources\MediaResource;
use Appetiser\PreSigned\Http\Requests\AttachMediaRequest;
use Appetiser\PreSigned\Services\CanAttachMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OnboardingController extends Controller
{
    use CanAttachMedia;

    public function avatar(UploadAvatarRequest $request): MediaResource
    {
        $data = $request->validated();

        /** @var User $user */
        $user = auth()->user();

        /** @var Mum $mum */
        $mum = $user->accountable;

        $avatar = DB::transaction(function () use ($data, $user, $mum) {
            $avatar = $user->setAvatar($data['avatar']);

            $mum->updateOnboardingFlag('has_onboarding_avatar');

            return $avatar;
        });

        return MediaResource::make($avatar);
    }

    public function gettingStarted(GettingStartedRequest $request, HubSpotService $hubSpotService)
    {
        /** @var User $user */
        $user = auth()->user();

        /** @var Mum $mum */
        $mum = $user->accountable;
        $updatedAccount = isset($user->first_name);

        $user = DB::transaction(function () use ($request, $user, $mum, $hubSpotService, $updatedAccount) {
            if (config('services.hubspot.enabled') && $user->hubspot_contact_id) {
                $hubSpotService->updateContact([
                    'firstname' => $request->validated('first_name'),
                    'lastname' => $request->validated('last_name'),
                    'preferred_name' => $request->validated('preferred_name'),
                    'profile_started_date' => $updatedAccount ? null : now(),
                ], $user->hubspot_contact_id);
            }

            $user->update([
                'first_name' => $request->validated('first_name'),
                'last_name' => $request->validated('last_name'),
                'preferred_name' => $request->validated('preferred_name'),
            ]);

            $mum->setDueDate($request->validated('due_date'));

            $mum->updateOnboardingFlag('has_onboarding_personal_details');

            return $user;
        });

        return UserResource::make($user->load('accountable.currentMumPregnancy'));
    }

    public function about(AboutRequest $request)
    {
        /** @var User $user */
        $user = auth()->user();

        /** @var Mum $mum */
        $mum = $user->accountable;

        DB::transaction(function () use ($request, $user, $mum) {
            $user->accountable()->update([
                'about' => $request->validated('about'),
            ]);

            $mum->updateOnboardingFlag('has_onboarding_about');
        });

        return UserResource::make($user->load('accountable'));
    }

    public function hospitalLocation(HospitalLocationRequest $request)
    {
        /** @var User $user */
        $user = auth()->user();

        /** @var Mum $mum */
        $mum = $user->accountable;

        DB::transaction(function () use ($request, $mum) {
            $isHomeBirth = $request->validated('is_home_birth', false);
            $birthHospitalId = $request->validated('birth_hospital_id');
            $homeBirthAffiliatedHospitalId = $request->validated('home_birth_affiliated_hospital_id');

            $mum->setHospital($birthHospitalId, $isHomeBirth, $homeBirthAffiliatedHospitalId);

            $mum->setLocation(
                $request->safe()->location['latitude'],
                $request->safe()->location['longitude'],
                $request->safe()->location
            );

            $mum->updateOnboardingFlag('has_onboarding_hospital_and_location');
        });

        return UserResource::make($user->load('accountable.currentMumPregnancy', 'accountable.location'));
    }

    public function interests(InterestsRequest $request)
    {
        /** @var User $user */
        $user = auth()->user();

        /** @var Mum $mum */
        $mum = $user->accountable;

        DB::transaction(function () use ($request, $user, $mum) {
            $user->setUserInterests($request->validated('interest_ids'));

            $mum->updateOnboardingFlag('has_onboarding_interests');
        });

        return UserResource::make($user->load('userInterests'));
    }

    public function avatarAttachMedia(AttachMediaRequest $request)
    {
        /** @var User $user */
        $user = $request->user();

        /** @var Mum $mum */
        $mum = $user->accountable;

        $avatar = DB::transaction(function () use ($request, $user, $mum) {
            $user->removeAvatar();

            $avatar = $this->attachMediaByIdTo($user, $request->media_id, MediaCollectionType::AVATAR);

            $mum->updateOnboardingFlag('has_onboarding_avatar');

            return $avatar;
        });

        return new MediaResource($avatar);
    }

    public function skipAvatar(Request $request)
    {
        /** @var User $user */
        $user = $request->user();

        /** @var Mum $mum */
        $mum = $user->accountable;

        $mum->updateOnboardingFlag('has_onboarding_avatar');

        return $this->respondWithEmptyData(200);
    }
}
