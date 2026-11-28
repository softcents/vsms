<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Services\TenantDomainService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class IdentifyTenantDomain
{
    private const RESERVED_SEGMENTS = [
        'admin', 'superadmin', 'superman', 'sp', 'ssp', 'customer', 'user',
        'auth', 'livewire', 'calling', 'audience', 'finance', 'support',
        'developers', 'reports', 'settings', 'tools', 'dashboard', 'login',
        'register', 'logout', 'terms', 'docs', 'health', 'downloads',
        'payments', 'webhooks', 'assets', 'web', 'storage', 'uploads',
        'favicon.png', 'logo.png', 'logo-white.png',
    ];

    public function __construct(
        private readonly TenantDomainService $tenantService
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        // Never override tenant context for Super Admin area
        if ($request->is('superadmin*', 'admin*')) {
            return $next($request);
        }

        $host = $request->getHost();

        // 1. Resolve by Custom Domain / Host
        $reseller = $this->tenantService->resolveByHost($host);

        // 2. Check path-based reseller URL
        if (! $reseller) {
            $routeReseller = $request->route('reseller');

            if (empty($routeReseller)) {
                $seg1 = mb_strtolower((string) $request->segment(1));
                $seg2 = mb_strtolower((string) $request->segment(2));
                $seg3 = mb_strtolower((string) $request->segment(3));

                if (in_array($seg3, ['register', 'login'], true)) {
                    $routeReseller = $request->segment(2);
                } elseif (in_array($seg2, ['register', 'login'], true)) {
                    if (! in_array($seg1, self::RESERVED_SEGMENTS, true)) {
                        $routeReseller = $request->segment(1);
                    }
                } elseif (! empty($seg1) && ! in_array($seg1, self::RESERVED_SEGMENTS, true)) {
                    $routeReseller = $request->segment(1);
                }
            }

            if (! empty($routeReseller)) {
                $reseller = $this->tenantService->resolveByCode((string) $routeReseller);
            }
        }

        // 3. Check ?sp= query parameter
        if (! $reseller) {
            $spQuery = $request->query('sp');
            if (! empty($spQuery)) {
                $reseller = $this->tenantService->resolveByCode((string) $spQuery);
            }
        }

        // 4. Check Authenticated User (belonging to Reseller or Sub-Reseller, or SP/SSP themselves)
        if (! $reseller && auth()->check()) {
            $user = auth()->user();
            if (! empty($user->parent_id)) {
                $parent = $user->parent;
                if ($parent && $parent->isSp()) {
                    $reseller = $parent;
                }
            } elseif ($user->isSp()) {
                $reseller = $user;
            }
        }

        // 5. Fallback: Persisted session or cookie (for returning visitors / customers of a reseller)
        if (! $reseller) {
            $persistedId = session('tenant_reseller_id') ?: $request->cookie('sp_signup_code');
            if (! empty($persistedId) && is_numeric($persistedId)) {
                $reseller = $this->tenantService->resolveByCode((string) $persistedId);
            }
        }

        if ($reseller) {
            // Persist for session and cookie
            if (! session()->has('tenant_reseller_id') || session('tenant_reseller_id') !== $reseller->id) {
                session()->put('tenant_reseller_id', $reseller->id);
            }
            cookie()->queue('sp_signup_code', (string) $reseller->id, 60 * 24 * 30);

            // Bind reseller model to application service container
            app()->instance('tenant_reseller', $reseller);

            // Share with all Blade views and Filament components
            view()->share('tenant_reseller', $reseller);

            if (! empty($reseller->brand_name)) {
                config(['app.name' => $reseller->brand_name]);
            }

            // Apply Reseller's custom Email (SMTP) Gateway if enabled
            app(\App\Services\ResellerNotificationService::class)->applySmtpConfig($reseller);
        }

        return $next($request);
    }
}
