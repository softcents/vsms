<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Services\TenantDomainService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class IdentifyTenantDomain
{
    public function __construct(
        private readonly TenantDomainService $tenantService
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();

        $reseller = $this->tenantService->resolveByHost($host);

        // Check path-based reseller URL: /{username}/{reseller_id}/register or /{reseller_id}/register
        if (! $reseller) {
            $routeReseller = $request->route('reseller');
            if (empty($routeReseller)) {
                if (in_array($request->segment(3), ['register', 'login'], true)) {
                    $routeReseller = $request->segment(2);
                } elseif (in_array($request->segment(2), ['register', 'login'], true)) {
                    $seg1 = $request->segment(1);
                    if (! in_array($seg1, ['admin', 'sp', 'user', 'auth'], true)) {
                        $routeReseller = $seg1;
                    }
                }
            }

            if (! empty($routeReseller)) {
                $reseller = $this->tenantService->resolveByCode((string) $routeReseller);
                if ($reseller) {
                    cookie()->queue('sp_signup_code', (string) $reseller->id, 60 * 24 * 30);
                }
            }
        }

        // Fallback: Check ?sp= query parameter or persisted sp_signup_code cookie (only for register/livewire, not plain /login)
        if (! $reseller) {
            $spQuery = $request->query('sp');
            if (! empty($spQuery)) {
                $reseller = $this->tenantService->resolveByCode((string) $spQuery);
                if ($reseller) {
                    cookie()->queue('sp_signup_code', (string) $reseller->id, 60 * 24 * 30);
                }
            } elseif ($request->cookie('sp_signup_code') && $request->is('register*', '*/register*')) {
                $reseller = $this->tenantService->resolveByCode((string) $request->cookie('sp_signup_code'));
            }
        }

        // If no tenant from URL/cookie, check if authenticated user belongs to a Reseller (SP)
        if (! $reseller && auth()->check() && ! empty(auth()->user()->parent_id)) {
            $parent = \App\Models\User::find(auth()->user()->parent_id);
            if ($parent && $parent->isSp()) {
                $reseller = $parent;
            }
        }

        if ($reseller) {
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
