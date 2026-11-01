<?php

declare(strict_types=1);

namespace App\Providers\Filament;

use App\Filament\Admin\Pages\Dashboard;
use App\Http\Middleware\AdminMiddleware;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Blade;
use Illuminate\View\Middleware\ShareErrorsFromSession;

final class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('superadmin')
            ->login(\App\Filament\User\Pages\Login::class)
            ->profile(\App\Filament\User\Pages\EditProfile::class)
            ->sidebarCollapsibleOnDesktop()
            ->databaseNotifications()
            ->brandLogoHeight('45px')
            ->brandLogo(fn () => url('logo.png?v=' . (file_exists(public_path('logo.png')) ? filemtime(public_path('logo.png')) : time())))
            ->darkModeBrandLogo(fn () => url('logo-white.png?v=' . (file_exists(public_path('logo-white.png')) ? filemtime(public_path('logo-white.png')) : (file_exists(public_path('logo.png')) ? filemtime(public_path('logo.png')) : time()))))
            ->favicon(fn () => url('favicon.png?v=' . (file_exists(public_path('favicon.png')) ? filemtime(public_path('favicon.png')) : time())))
            ->brandName(fn () => cache('system_app_name', config('app.name', 'Voice Call')))
            ->colors([
                'primary' => Color::Blue,
            ])
            ->discoverResources(in: app_path('Filament/Admin/Resources'), for: 'App\Filament\Admin\Resources')
            ->discoverPages(in: app_path('Filament/Admin/Pages'), for: 'App\Filament\Admin\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Admin/Widgets'), for: 'App\Filament\Admin\Widgets')
            ->navigationGroups(\App\Enums\AdminNavigationGroup::class)
            ->middleware([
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
                AdminMiddleware::class,
            ])
            ->viteTheme('resources/css/app.css')
            ->spa()
            ->unsavedChangesAlerts()
            ->renderHook(
                name: PanelsRenderHook::GLOBAL_SEARCH_AFTER,
                hook: fn () => Blade::render("@livewire('server-actions')")
            );
    }
}
