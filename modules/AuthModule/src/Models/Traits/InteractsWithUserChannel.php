<?php

namespace Appetiser\Auth\Models\Traits;

use App\Models\UserChannel;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

trait InteractsWithUserChannel
{
    public function userChannel(): HasOne
    {
        return $this->hasOne(UserChannel::class, 'user_id');
    }

    public function setUserChannel(): void
    {
        DB::transaction(function () {
            $this->userChannel()->updateOrCreate([], [
                'channel_name_id' => Str::uuid()->toString(),
            ]);
        });
    }
}
