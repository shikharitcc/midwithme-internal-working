<?php

namespace App\Models;

use Appetiser\Auth\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int $notification_setting_id
 * @property bool $is_email_enabled
 * @property User $user
 * @property NotificationSetting $notificationSetting
 */
class UserNotificationSetting extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'is_email_enabled' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function notificationSetting(): BelongsTo
    {
        return $this->belongsTo(NotificationSetting::class);
    }

    public function setEmailSetting(bool $isEmailEnabled): void
    {
        $this->update([
            'is_email_enabled' => $isEmailEnabled
        ]);
    }
}
