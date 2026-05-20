<?php

namespace Modules\Purchasing\Providers;

use App\Filament\Plugins\DashStackThemePlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Modules\Inventory\Filament\Resources\ResPartnerVendorCategoryResource;
use Modules\Inventory\Filament\Resources\ResPartnerVendorResource;

class PurchasingPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
//            ->default()
            ->id('purchasing')
            ->path('purchasing')
            ->login()
            ->colors([
                'primary' => Color::Amber,
            ])
            ->plugins([
                DashStackThemePlugin::make(),
            ])
            ->discoverResources(in: base_path('Modules/Purchasing/app/Filament/Resources'), for: 'Modules\\Purchasing\\Filament\\Resources')
            ->discoverPages(in: base_path('Modules/Purchasing/Filament/Pages'), for: 'Modules\\Purchasing\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->resources([
                ResPartnerVendorCategoryResource::class,
                ResPartnerVendorResource::class,
            ])
            ->discoverWidgets(in: base_path('Modules/Purchasing/app/Filament/Widgets'), for: 'Modules\\Purchasing\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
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
            ]);
    }
}
