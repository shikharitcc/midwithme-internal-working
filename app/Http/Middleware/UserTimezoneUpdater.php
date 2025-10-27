<?php

namespace App\Http\Middleware;

use App\Support\Timezone;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserTimezoneUpdater
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() && $request->hasHeader('Timezone') && Timezone::isValid($request->header('Timezone'))) {
            $user = $request->user();
            $tz = $request->header('Timezone');

            if ($user->timezone != $tz) {
                $user->timezone = $tz;
                $user->save();
            }
        }

        return $next($request);
    }
}
