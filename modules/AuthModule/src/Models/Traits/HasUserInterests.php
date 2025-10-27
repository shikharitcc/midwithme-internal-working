<?php

namespace Appetiser\Auth\Models\Traits;

use App\Models\UserInterest;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait HasUserInterests
{
    public function userInterests(): HasMany
    {
        return $this->hasMany(UserInterest::class, 'user_id');
    }

    public function setUserInterests(?array $interestIds): void
    {
        if (is_null($interestIds)) {
            return;
        }

        $this->userInterests()->delete();
        foreach ($interestIds as $interestId) {
            $this->userInterests()->updateOrCreate([
                'interest_id' => $interestId,
            ]);
        }
    }
}
