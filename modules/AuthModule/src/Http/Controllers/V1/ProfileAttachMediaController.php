<?php

namespace Appetiser\Auth\Http\Controllers\V1;

use Appetiser\Auth\Http\Controllers\Controller;
use Appetiser\Auth\Http\Resources\UserResource;
use Appetiser\Media\Enums\MediaCollectionType;
use Appetiser\PreSigned\Http\Requests\AttachMediaRequest;
use Appetiser\PreSigned\Services\CanAttachMedia;

class ProfileAttachMediaController extends Controller
{
    use CanAttachMedia;

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(AttachMediaRequest $request): UserResource
    {
        $user = $request->user();

        $user->removeAvatar();

        $this->attachMediaByIdTo($user, $request->media_id, MediaCollectionType::AVATAR);

        return new UserResource($user->load('avatar'));
    }
}
