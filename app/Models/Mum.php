<?php

namespace App\Models;

use App\Models\Traits\CanBeOnboarded;
use App\Models\Traits\HasAccount;
use App\Models\Traits\Mum\EagerLoadMatchedMumHospital;
use App\Models\Traits\Mum\HasMumPairRequest;
use App\Models\Traits\Mum\HasMumPregnancies;
use App\Models\Traits\Mum\InteractsWithChecklist;
use Appetiser\Auth\Models\User;
use App\Observers\MumObserver;
use Appetiser\Chat\Models\Channel;
use Appetiser\Location\Models\Traits\HasLocation;
use Appetiser\Reporting\Models\Traits\CanBeReported;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property User $account
 * @property MumPairRequest $mumPairRequest
 */
class Mum extends Model
{
    use CanBeReported;
    use EagerLoadMatchedMumHospital;
    use HasAccount;
    use HasFactory;
    use HasLocation;
    use HasMumPairRequest;
    use HasMumPregnancies;
    use InteractsWithChecklist;
    use CanBeOnboarded;

    protected $guarded = [];

    protected $casts = [
        'completed_at' => 'datetime',
        'created_at' => 'datetime',
        'has_onboarding_personal_details' => 'boolean',
        'has_onboarding_avatar' => 'boolean',
        'has_onboarding_about' => 'boolean',
        'has_onboarding_hospital_and_location' => 'boolean',
        'has_onboarding_interests' => 'boolean',
        'is_checklist_shared' => 'boolean',
        'is_tutorial_navigation_done' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::observe(MumObserver::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Relations
    |--------------------------------------------------------------------------
    */

    public function checklists(): BelongsToMany
    {
        return $this->belongsToMany(Checklist::class, 'mum_checklists')
            ->withPivot('id', 'done_at')
            ->using(MumChecklist::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Helper
    |--------------------------------------------------------------------------
    */

    public function getIsPairedAttribute(): bool
    {
        if ($this->relationLoaded('mumPairRequests')) {
            return $this->hasAcceptedPairRequest();
        }

        return false;
    }

    public function checkIfMumIsPairedButNotToCurrentChatChannel(Channel $channel): bool
    {
        return $this->mumPairRequest?->isAccepted() && $this->mumPairRequest?->id !== $channel->mumPairRequest?->id;
    }
}
