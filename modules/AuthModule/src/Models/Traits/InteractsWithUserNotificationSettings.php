<?php

namespace Appetiser\Auth\Models\Traits;

use App\Enums\UserType;
use App\Models\NotificationSetting;
use App\Models\UserNotificationSetting;
use Appetiser\Auth\Models\Traits\InteractsWithUserNotificationSettings\CanSendChatNotificationToCounterpartUser;
use Appetiser\Auth\Models\Traits\InteractsWithUserNotificationSettings\CanSendSubscribeNotificationToStudentMidwife;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait InteractsWithUserNotificationSettings
{
    use CanSendChatNotificationToCounterpartUser;
    use CanSendSubscribeNotificationToStudentMidwife;

    public function userNotificationSettings(): HasMany
    {
        return $this->hasMany(UserNotificationSetting::class);
    }

    public function setNotificationSettings(): void
    {
        $notificationSettings = collect();
        
        if ($this->accountable_type === UserType::MUM) {
            $notificationSettings = NotificationSetting::query()
                ->where('type', UserType::MUM)
                ->get();
        }

        if ($this->accountable_type === UserType::STUDENT_MIDWIFE) {
            $notificationSettings = NotificationSetting::query()
                ->where('type', UserType::STUDENT_MIDWIFE)
                ->get();
        }

        if ($notificationSettings->count() > 0) {
            foreach ($notificationSettings as $notificationSetting) {
                $this->userNotificationSettings()
                    ->firstOrCreate([
                        'notification_setting_id' => $notificationSetting->id,
                    ], [
                        'is_email_enabled' => true,
                    ]);
            }
        }
    }

    public function isNotificationSettingExist(UserNotificationSetting $userNotificationSetting): bool
    {
        return $this->userNotificationSettings()
            ->where('id', $userNotificationSetting->id)
            ->exists();
    }

    public function findUserNotificationSetting(string $notificationSettingCode): ?UserNotificationSetting
    {
        return $this->userNotificationSettings()
            ->whereHas('notificationSetting', function ($query) use ($notificationSettingCode) {
                $query->where('code', $notificationSettingCode);
            })
            ->first();
    }
}