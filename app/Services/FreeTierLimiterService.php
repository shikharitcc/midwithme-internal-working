<?php

namespace App\Services;

use App\Enums\FreeTierLimiterType;
use App\Models\FreeTierLimiter;
use Appetiser\Auth\Models\User;

class FreeTierLimiterService
{
    public const STUDENT_MIDWIFE_PROFILE_VIEW_LIMIT = 3;

    public function hasConsumedStudentMidwifeProfileViewing(User $user, User $studentMidwifeUser): bool
    {
        $profiles = $user->freeTierLimiters()->where('type', FreeTierLimiterType::STUDENT_MIDWIFE_PROFILE_VIEW)
            ->where('created_at', '>=', now()->subDays(7))
            ->get();

        if ($profiles->contains('viewed_user_id', $studentMidwifeUser->id)) {
            return false;
        }

        $consumed = $profiles->count() >= self::STUDENT_MIDWIFE_PROFILE_VIEW_LIMIT;

        if ($consumed) {
            return true;
        }

        $viewed = FreeTierLimiter::query()
            ->where('type', FreeTierLimiterType::STUDENT_MIDWIFE_PROFILE_VIEW)
            ->where('viewed_user_id', $studentMidwifeUser->id)
            ->where('user_id', $user->id)
            ->where('created_at', '>=', now()->subDays(7))
            ->exists();

        if (! $viewed) {
            $user->freeTierLimiters()->create([
                'type' => FreeTierLimiterType::STUDENT_MIDWIFE_PROFILE_VIEW,
                'viewed_user_id' => $studentMidwifeUser->id,
            ]);
        }

        return false;
    }
}
