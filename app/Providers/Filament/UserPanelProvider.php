<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use App\Enums\UserNavigationGroup;
use App\Filament\User\Pages\Account\Banned;
use App\Filament\User\Pages\Account\Pending;
use App\Filament\User\Pages\Account\Rejected;
use App\Filament\User\Pages\Dashboard;
use App\Filament\User\Pages\EditProfile;
use App\Filament\User\Pages\Register;
use App\Http\Middleware\HandleUserStatus;
use App\Http\Middleware\UserMiddleware;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\Width;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

final class UserPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('user')
            ->path('')
            ->homeUrl('/dashboard')
            ->login(\App\Filament\User\Pages\Login::class)
            ->profile(EditProfile::class)
            ->registration(Register::class)
            ->passwordReset()
            ->emailVerification()
            ->databaseNotifications()
            ->emailChangeVerification()
            ->sidebarCollapsibleOnDesktop()
            ->favicon(url('favicon.png'))
            ->brandName(function (): string {
                $reseller = app()->bound('tenant_reseller')
                    ? app('tenant_reseller')
                    : (auth()->check() ? auth()->user()->parent : null);

                if ($reseller) {
                    return (string) ($reseller->brand_name ?: $reseller->company_name ?: $reseller->name);
                }

                return cache('system_app_name', config('app.name', 'Voice Call'));
            })
            ->brandLogoHeight('75px')
            ->brandLogo(function (): ?string {
                $reseller = app()->bound('tenant_reseller')
                    ? app('tenant_reseller')
                    : (auth()->check() ? auth()->user()->parent : null);

                if ($reseller) {
                    if (! empty($reseller->brand_logo)) {
                        $v = file_exists(public_path('storage/'.$reseller->brand_logo)) ? filemtime(public_path('storage/'.$reseller->brand_logo)) : time();

                        return asset('storage/'.$reseller->brand_logo).'?v='.$v;
                    }
                    if (! empty($reseller->avatar_url)) {
                        return asset('storage/'.$reseller->avatar_url);
                    }

                    return null;
                }

                return url('logo.png?v='.filemtime(public_path('logo.png')));
            })
            ->darkModeBrandLogo(function (): ?string {
                $reseller = app()->bound('tenant_reseller')
                    ? app('tenant_reseller')
                    : (auth()->check() ? auth()->user()->parent : null);

                if ($reseller) {
                    if (! empty($reseller->brand_logo)) {
                        $v = file_exists(public_path('storage/'.$reseller->brand_logo)) ? filemtime(public_path('storage/'.$reseller->brand_logo)) : time();

                        return asset('storage/'.$reseller->brand_logo).'?v='.$v;
                    }
                    if (! empty($reseller->avatar_url)) {
                        return asset('storage/'.$reseller->avatar_url);
                    }

                    return null;
                }

                return url('logo-white.png?v='.filemtime(public_path('logo-white.png')));
            })
            ->darkMode(false)
            ->colors([
                'primary' => Color::hex('#4876FF'),
            ])
            ->maxContentWidth(Width::Full)
            ->discoverResources(in: app_path('Filament/User/Resources'), for: 'App\Filament\User\Resources')
            ->discoverPages(in: app_path('Filament/User/Pages'), for: 'App\Filament\User\Pages')
            ->pages([
                Dashboard::class,
                Pending::class,
                Rejected::class,
                Banned::class,
            ])
            ->discoverWidgets(in: app_path('Filament/User/Widgets'), for: 'App\Filament\User\Widgets')
            ->widgets([
                // AccountWidget::class,
                // FilamentInfoWidget::class,
            ])
            ->navigationGroups([
                NavigationGroup::make(UserNavigationGroup::Calling->getLabel()),
                NavigationGroup::make(UserNavigationGroup::Sip->getLabel()),
                NavigationGroup::make(UserNavigationGroup::Audience->getLabel()),
                NavigationGroup::make(UserNavigationGroup::Reports->getLabel()),
                NavigationGroup::make(UserNavigationGroup::Finance->getLabel()),
                NavigationGroup::make(UserNavigationGroup::Support->getLabel()),
                NavigationGroup::make(UserNavigationGroup::Developers->getLabel()),
            ])
            ->navigationItems([
                NavigationItem::make('docs')
                    ->group(UserNavigationGroup::Developers->getLabel())
                    ->label('API Documentation')
                    ->url('/docs', true)
                    ->icon('heroicon-o-book-open')
                    ->sort(3),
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
                UserMiddleware::class,
                HandleUserStatus::class,
            ])
            ->renderHook(
                name: PanelsRenderHook::HEAD_END,
                hook: fn (): string => '<script src="/assets/js/chart.min.js"></script>'
            )
            ->renderHook(
                name: PanelsRenderHook::GLOBAL_SEARCH_BEFORE,
                hook: fn (): string => Blade::render('@livewire(\'user-balance\')')
            )
            ->routes(function (): void {
                $reserved = '(?!(?:admin|superadmin|superman|sp|ssp|reseller|subreseller|customer|user|auth|livewire)(?:/|$))[A-Za-z0-9_.-]+';

                \Illuminate\Support\Facades\Route::get('{username}/{reseller}/register', Register::class)
                    ->where('username', $reserved)
                    ->where('reseller', '[0-9]+')
                    ->name('reseller.user.register');

                \Illuminate\Support\Facades\Route::get('{username}/{reseller}/login', \App\Filament\User\Pages\Login::class)
                    ->where('username', $reserved)
                    ->where('reseller', '[0-9]+')
                    ->name('reseller.user.login');

                \Illuminate\Support\Facades\Route::get('{reseller}/register', Register::class)
                    ->where('reseller', $reserved)
                    ->name('reseller.register');

                \Illuminate\Support\Facades\Route::get('{reseller}/login', \App\Filament\User\Pages\Login::class)
                    ->where('reseller', $reserved)
                    ->name('reseller.login');
            })
            ->viteTheme('resources/css/app.css')
            ->spa()
            ->databaseTransactions()
            ->unsavedChangesAlerts();
    }
}
