<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsureApiIpWhitelisted
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user) {
            $clientIp = $this->getClientIp($request);

            if (! $user->isIpWhitelisted($clientIp)) {
                return response()->json([
                    'status' => 'error',
                    'code' => 2003,
                    'message' => 'Your IP address is not whitelisted (' . ($clientIp ?: 'unknown') . ').',
                    'errors' => [
                        'ip' => ['Your IP address (' . ($clientIp ?: 'unknown') . ') is not whitelisted in your account. Please add it to your IP Whitelist in your customer portal.'],
                    ],
                ], 403);
            }
        }

        return $next($request);
    }

    /**
     * Resolve the client's real IP address through reverse proxies.
     */
    private function getClientIp(Request $request): ?string
    {
        $headerCandidates = [
            'CF-Connecting-IP',
            'X-Real-IP',
            'X-Forwarded-For',
        ];

        foreach ($headerCandidates as $header) {
            if ($request->headers->has($header)) {
                $raw = (string) $request->headers->get($header);
                $ips = explode(',', $raw);
                $ip = trim($ips[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }

        return $request->ip();
    }
}
