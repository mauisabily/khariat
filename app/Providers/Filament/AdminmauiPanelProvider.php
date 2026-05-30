<?php

namespace App\Providers\Filament;

use App\Filament\Adminmaui\Pages\MyProfile;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminmauiPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('adminmaui')
            ->path('adminmaui')
            ->login()
            ->brandName('e-Khairat Ahli')
            ->colors([
                'primary' => Color::Amber,
            ])
            ->font('Poppins')
            ->discoverResources(in: app_path('Filament/Adminmaui/Resources'), for: 'App\Filament\Adminmaui\Resources')
            ->discoverPages(in: app_path('Filament/Adminmaui/Pages'), for: 'App\Filament\Adminmaui\Pages')
            ->pages([
                Dashboard::class,
                MyProfile::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Adminmaui/Widgets'), for: 'App\Filament\Adminmaui\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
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
            ]);
    }
}
