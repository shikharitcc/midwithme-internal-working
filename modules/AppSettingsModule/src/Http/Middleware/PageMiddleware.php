<?php

namespace Appetiser\AppSettings\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PageMiddleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        $enabled = config("appetiser.app_settings.enable_page_$request->pageType");

        if (! $enabled) {
            abort(404);
        }

        return $next($request);
    }
}
