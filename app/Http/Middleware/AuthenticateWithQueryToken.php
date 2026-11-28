<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class AuthenticateWithQueryToken
{
    /**
     * Handle an incoming request.
     *
     * Allows API clients to authenticate via query string parameter (e.g. ?api_key=... or ?api_token=...)
     * and normalizes common parameter aliases for browser GET requests.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->bearerToken()) {
            $token = $request->query('api_key')
                ?? $request->query('api_token')
                ?? $request->query('token')
                ?? $request->query('key')
                ?? $request->input('api_key')
                ?? $request->input('api_token');

            if ($token && is_string($token)) {
                $request->headers->set('Authorization', 'Bearer '.mb_trim($token));
            }
        }

        // Ensure JSON response is returned even when accessed directly from browser address bar
        if (! $request->headers->has('Accept') || $request->headers->get('Accept') === '*/*') {
            $request->headers->set('Accept', 'application/json');
        }

        // Parameter aliases normalization for easy GET URL integration
        $merge = [];
        if (! $request->has('recipient') && $request->has('phone_number')) {
            $merge['recipient'] = $request->input('phone_number');
        } elseif (! $request->has('recipient') && $request->has('numbers')) {
            $merge['recipient'] = $request->input('numbers');
        } elseif (! $request->has('recipient') && $request->has('to')) {
            $merge['recipient'] = $request->input('to');
        }

        if (! $request->has('phone_number') && $request->has('recipient')) {
            $merge['phone_number'] = $request->input('recipient');
        } elseif (! $request->has('phone_number') && $request->has('numbers')) {
            $merge['phone_number'] = $request->input('numbers');
        } elseif (! $request->has('phone_number') && $request->has('to')) {
            $merge['phone_number'] = $request->input('to');
        }

        if (! $request->has('code') && $request->has('otp')) {
            $merge['code'] = $request->input('otp');
        }

        if (! empty($merge)) {
            $request->merge($merge);
        }

        return $next($request);
    }
}
