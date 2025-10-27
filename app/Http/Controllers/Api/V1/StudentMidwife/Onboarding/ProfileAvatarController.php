<?php

namespace App\Http\Controllers\Api\V1\StudentMidwife\Onboarding;

use App\Http\Controllers\Controller;
use App\Http\Requests\StudentMidwife\Onboarding\UploadAvatarRequest;
use App\Models\StudentMidwife;
use Appetiser\Auth\Models\User;
use Appetiser\Media\Enums\MediaCollectionType;
use Appetiser\Media\Http\Resources\MediaResource;
use Appetiser\PreSigned\Http\Requests\AttachMediaRequest;
use Appetiser\PreSigned\Services\CanAttachMedia;
use Illuminate\Support\Facades\DB;

class ProfileAvatarController extends Controller
{
    use CanAttachMedia;

    public function __invoke(UploadAvatarRequest $request): MediaResource
    {
        $data = $request->validated();

        /** @var User $user */
        $user = auth()->user();

        /** @var StudentMidwife $studentMidwife */
        $studentMidwife = $user->accountable;

        $avatar = DB::transaction(function () use ($data, $user, $studentMidwife) {
            $avatar = $user->setAvatar($data['avatar']);

            $studentMidwife->updateOnboardingFlag('has_onboarding_avatar');

            return $avatar;
        });

        return new MediaResource($avatar);
    }

    public function attachMedia(AttachMediaRequest $request)
    {
        /** @var User $user */
        $user = $request->user();

        /** @var StudentMidwife $studentMidwife */
        $studentMidwife = $user->accountable;

        $avatar = DB::transaction(function () use ($request, $user, $studentMidwife) {
            $user->removeAvatar();

            $avatar = $this->attachMediaByIdTo($user, $request->media_id, MediaCollectionType::AVATAR);

            $studentMidwife->updateOnboardingFlag('has_onboarding_avatar');

            return $avatar;
        });

        return new MediaResource($avatar);
    }
}
