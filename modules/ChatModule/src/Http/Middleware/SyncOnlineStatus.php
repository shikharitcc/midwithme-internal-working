<?php

namespace Appetiser\Chat\Http\Middleware;

use Appetiser\Chat\Models\Traits\HandlesOnlineStatus;
use Closure;
use Illuminate\Http\Request;

class SyncOnlineStatus
{
    public function handle(Request $request, Closure $next): mixed
    {
        /** @var HandlesOnlineStatus $user */
        if ($user = $request->user()) {
            if (in_array(HandlesOnlineStatus::class, class_uses_recursive($user))) {
                $user->syncOnlineStatus();
            }
        }

        return $next($request);
    }
}
