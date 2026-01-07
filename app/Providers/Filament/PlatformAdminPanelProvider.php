<?php

namespace App\Providers\Filament;

use App\Http\Middleware\EnsurePlatformAdmin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Contracts\Auth\Authenticatable;

class PlatformAdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('platform-admin')
            ->path('platform-admin')
            ->login()
            ->colors([
                'primary' => Color::Blue,
                'danger' => Color::Red,
                'gray' => Color::Zinc,
                'info' => Color::Sky,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
            ])
            ->font('Inter')
            ->profile()
            ->brandName('Captin Trip')
            ->brandLogo(asset('favicon.ico'))
            ->favicon(asset('favicon.ico'))
            ->darkMode(true)
            ->sidebarCollapsibleOnDesktop()
            ->navigationGroups([
                'Travel Management',
                'Bookings & Payments',
                'System & Users',
            ])
            ->discoverResources(in: app_path('Filament/PlatformAdmin/Resources'), for: 'App\Filament\PlatformAdmin\Resources')
            ->discoverPages(in: app_path('Filament/PlatformAdmin/Pages'), for: 'App\Filament\PlatformAdmin\Pages')
            ->pages([
                \App\Filament\PlatformAdmin\Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/PlatformAdmin/Widgets'), for: 'App\Filament\PlatformAdmin\Widgets')
            ->widgets([
                
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                EnsurePlatformAdmin::class,
            ])
            ->authGuard('web')
            ->viteTheme('resources/css/filament/platform-admin/theme.css');
    }
}
