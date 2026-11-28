<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

final class SspMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            if ($request->user()->isSsp() || $request->user()->isAdmin()) {
                return $next($request);
            }

            if ($request->user()->isDirectSp()) {
                return redirect('/sp');
            }

            if ($request->user()->isUser()) {
                return redirect('/dashboard');
            }
        }

        return redirect('/ssp/login');
    }
}
