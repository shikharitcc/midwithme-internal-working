<?php

namespace App\Policies;

use App\Models\UserNotificationSetting;
use Appetiser\Auth\Models\User;
use Illuminate\Auth\Access\Response;

class UserNotificationSettingPolicy
{
    public function update(User $user, UserNotificationSetting $userNotificationSetting): Response
    {
        if (!$user->isNotificationSettingExist($userNotificationSetting)) {
            return Response::deny('You do not own this notification setting.');
        }

        return Response::allow();
    }
}
