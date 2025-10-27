<?php

namespace Appetiser\Auth\Http\Controllers\V1;

use Appetiser\Auth\Http\Controllers\Controller;
use Appetiser\Auth\Http\Requests\StoreAvatarRequest;
use Appetiser\Auth\Models\User;
use Appetiser\Media\Http\Resources\MediaResource;

class ProfileAvatarController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Store new user avatar
     */
    public function store(StoreAvatarRequest $request): MediaResource
    {
        $data = $request->validated();

        /** @var User $user */
        $user = auth()->user();

        $avatar = $user->setAvatar($data['avatar']);

        return new MediaResource($avatar);
    }
}
