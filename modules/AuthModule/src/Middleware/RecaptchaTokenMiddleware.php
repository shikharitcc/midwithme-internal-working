<?php

namespace Appetiser\Auth\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use ReCaptcha\ReCaptcha;
use Symfony\Component\HttpFoundation\Response;

class RecaptchaTokenMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (blank($token = $request->input('recaptcha') ?? $request->header('X-Recaptcha-Token'))) {
            return $next($request);
        }

        $resp = (new ReCaptcha(config('recaptcha.secret_key')))->verify($token, $request->ip());

        return match ($resp->isSuccess()) {
            true => $next($request),
            default => new JsonResponse([
                'message' => 'Oops! Something went wrong. Please refresh the page and try again.',
            ], Response::HTTP_FORBIDDEN)
        };
    }
}
