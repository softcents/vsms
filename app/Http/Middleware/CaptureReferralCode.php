<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class CaptureReferralCode
{
    public function handle(Request $request, Closure $next): Response
    {
        $ref = $request->query('ref') ?: $request->query('aff');
        if (! empty($ref)) {
            $refStr = mb_strtoupper(mb_trim((string) $ref));
            session()->put('affiliate_ref', $refStr);
            cookie()->queue('affiliate_ref', $refStr, 60 * 24 * 30); // 30 days
        }

        return $next($request);
    }
}
