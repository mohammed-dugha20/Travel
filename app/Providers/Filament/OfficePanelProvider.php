<?php

namespace App\Providers\Filament;

use App\Http\Middleware\EnsureOfficeManager;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

use Filament\Navigation\NavigationItem;

class OfficePanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('office')
            ->path('office')
            ->login()
            ->colors([
                'primary' => Color::Indigo,
                'danger' => Color::Red,
                'gray' => Color::Slate,
                'info' => Color::Blue,
                'success' => Color::Green,
                'warning' => Color::Orange,
            ])
            ->font('Inter')
            ->brandName(__('🏢 Office Manager Panel'))
            ->brandLogo(asset('favicon.ico'))
            ->favicon(asset('favicon.ico'))
            ->darkMode(true)
            ->sidebarCollapsibleOnDesktop()
            ->navigationItems([
                NavigationItem::make(__('Home Page'))
                    ->url('/home', shouldOpenInNewTab: false)
                    ->icon('heroicon-o-home')
                    ->sort(-1),
            ])
            ->navigationGroups([
                __('Bookings'),
                __('Travel Management'),
                __('Reports'),
            ])
            ->discoverResources(in: app_path('Filament/Office/Resources'), for: 'App\Filament\Office\Resources')
            ->discoverPages(in: app_path('Filament/Office/Pages'), for: 'App\Filament\Office\Pages')
            ->pages([
                \App\Filament\Office\Pages\EditOfficeProfile::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Office/Widgets'), for: 'App\Filament\Office\Widgets')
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
                EnsureOfficeManager::class,
                \App\Http\Middleware\CheckOfficeApproved::class,
            ])
            ->authGuard('web')
            ->viteTheme('resources/css/filament/office/theme.css');
    }
}

