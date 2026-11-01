<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

final class UserMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            if ($request->user()->isUser()) {
                return $next($request);
            }

            if ($request->user()->isAdmin()) {
                return redirect('/superadmin');
            }

            if ($request->user()->isDirectSp()) {
                return redirect('/sp');
            }

            if ($request->user()->isSsp()) {
                return redirect('/ssp');
            }
        }

        return redirect('/login');
    }
}
