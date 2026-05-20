<?php

namespace Modules\Inventory\Providers;

use App\Filament\Plugins\DashStackThemePlugin;
use App\Filament\Widgets\AccountWidget;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\AuthenticateSession;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Modules\Purchasing\Filament\Resources\PchRequestResource;

class InventoryPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
//            ->default()
            ->id('inventory')
            ->path('inventory')
            ->brandName('Inventory')
            ->login()
            ->colors([
                'primary' => Color::Amber,
            ])
            ->plugins([
                DashStackThemePlugin::make(),
            ])
            ->discoverResources(in: base_path('Modules/Inventory/app/Filament/Resources'), for: 'Modules\\Inventory\\Filament\\Resources')
            ->discoverPages(in: base_path('Modules/Inventory/Filament/Pages'), for: 'Modules\\Inventory\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->resources([
                PchRequestResource::class,
            ])
            ->discoverWidgets(in: base_path('Modules/Inventory/app/Filament/Widgets'), for: 'Modules\\Inventory\\Filament\\Widgets')
            ->widgets([
                AccountWidget::class,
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
