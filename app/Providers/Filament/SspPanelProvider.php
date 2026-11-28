<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use App\Filament\Sp\Pages\Dashboard;
use App\Http\Middleware\SspMiddleware;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

final class SspPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('ssp')
            ->path('ssp')
            ->login(\App\Filament\User\Pages\Login::class)
            ->profile(\App\Filament\User\Pages\EditProfile::class)
            ->sidebarCollapsibleOnDesktop()
            ->databaseNotifications()
            ->brandName(function (): string {
                $reseller = app()->bound('tenant_reseller')
                    ? app('tenant_reseller')
                    : (auth()->check() && auth()->user()->isSsp() ? auth()->user() : null);

                if ($reseller) {
                    return ($reseller->brand_name ?: $reseller->company_name ?: $reseller->name).' | Sub-Reseller';
                }

                return 'Sub-Reseller Portal';
            })
            ->brandLogoHeight('75px')
            ->brandLogo(function (): ?string {
                $reseller = app()->bound('tenant_reseller')
                    ? app('tenant_reseller')
                    : (auth()->check() && auth()->user()->isSsp() ? auth()->user() : null);

                if ($reseller && ! empty($reseller->brand_logo)) {
                    $v = file_exists(public_path('storage/'.$reseller->brand_logo)) ? filemtime(public_path('storage/'.$reseller->brand_logo)) : time();

                    return asset('storage/'.$reseller->brand_logo).'?v='.$v;
                }

                return file_exists(public_path('logo.png')) ? url('logo.png?v='.filemtime(public_path('logo.png'))) : null;
            })
            ->darkModeBrandLogo(function (): ?string {
                $reseller = app()->bound('tenant_reseller')
                    ? app('tenant_reseller')
                    : (auth()->check() && auth()->user()->isSsp() ? auth()->user() : null);

                if ($reseller && ! empty($reseller->brand_logo)) {
                    $v = file_exists(public_path('storage/'.$reseller->brand_logo)) ? filemtime(public_path('storage/'.$reseller->brand_logo)) : time();

                    return asset('storage/'.$reseller->brand_logo).'?v='.$v;
                }

                return file_exists(public_path('logo-white.png')) ? url('logo-white.png?v='.filemtime(public_path('logo-white.png'))) : null;
            })
            ->favicon(url('favicon.png'))
            ->darkMode(false)
            ->colors([
                'primary' => Color::Teal,
            ])
            ->discoverResources(in: app_path('Filament/Sp/Resources'), for: 'App\Filament\Sp\Resources')
            ->discoverPages(in: app_path('Filament/Sp/Pages'), for: 'App\Filament\Sp\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Sp/Widgets'), for: 'App\Filament\Sp\Widgets')
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Users & Resellers')
                    ->collapsible(false),
                NavigationGroup::make()
                    ->label('Voice & SIP')
                    ->collapsible(false),
                NavigationGroup::make()
                    ->label('Reports & Analytics')
                    ->collapsible(false),
                NavigationGroup::make()
                    ->label('Billing & Finance')
                    ->collapsible(false),
                NavigationGroup::make()
                    ->label('White-label & Brand')
                    ->collapsible(false),
                NavigationGroup::make()
                    ->label('Support & Notices')
                    ->collapsible(false),
            ])
            ->middleware([
                \App\Http\Middleware\IdentifyTenantDomain::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                SspMiddleware::class,
            ])
            ->viteTheme('resources/css/app.css')
            ->spa()
            ->unsavedChangesAlerts()
            ->renderHook(
                name: PanelsRenderHook::GLOBAL_SEARCH_BEFORE,
                hook: fn (): string => Blade::render('@livewire(\'user-balance\')')
            );
    }
}
