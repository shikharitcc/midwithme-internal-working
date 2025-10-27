<?php

namespace Appetiser\Chat\Models\Traits;

use App\Enums\FreeTierLimiterType;
use App\Models\FreeTierLimiter;

trait HasFreeTier
{
    public function freeTierLimiters()
    {
        return $this->hasMany(FreeTierLimiter::class);
    }

    public function scopeStudentMidwifeProfilePreviewLimiter(): int
    {
        return $this->freeTierLimiters()->where(
            'type', '=', FreeTierLimiterType::STUDENT_MIDWIFE_PROFILE_PREVIEW
        );
    }

    public function scopeStudentMidwifeProfileViewLimiter(): int
    {
        return $this->freeTierLimiters()->where(
            'type', '=', FreeTierLimiterType::STUDENT_MIDWIFE_PROFILE_VIEW
        );
    }
}
