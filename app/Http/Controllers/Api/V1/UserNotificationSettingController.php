<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserNotificationSettingResource;
use Appetiser\Auth\Models\User;
use Illuminate\Support\Collection;
use App\Models\UserNotificationSetting;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Gate;

class UserNotificationSettingController extends Controller
{
    public function index(): JsonResource
    {
        /** @var User $user */
        $user = auth()->user();

        /** @var Collection<UserNotificationSetting> */
        $userNotificationSettings = $user->userNotificationSettings->load(['notificationSetting']);

        return UserNotificationSettingResource::collection($userNotificationSettings);
    }

    public function update(Request $request, UserNotificationSetting $userNotificationSetting): UserNotificationSettingResource
    {
        $request->validate([
            'is_email_enabled' => 'required|boolean',
        ]);

        Gate::authorize('update', $userNotificationSetting);

        $userNotificationSetting->setEmailSetting(
            isEmailEnabled: $request->input('is_email_enabled')
        );

        return UserNotificationSettingResource::make($userNotificationSetting->load('notificationSetting'));
    }
}
