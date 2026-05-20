<?php

namespace Modules\HumanResource\Providers;

use App\Filament\Plugins\DashStackThemePlugin;
use App\Filament\Resources\ResBranchResource;
use App\Filament\Resources\ResLocationResource;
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
use Modules\HumanResource\Filament\Resources\HrDocumentTypeResource;
use Modules\Marketing\Filament\Resources\UtmMediumResource;
use Modules\Marketing\Filament\Resources\UtmSourceResource;

class HumanResourcePanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
//            ->default()
            ->id('human-resource')
            ->path('human-resource')
            ->brandName('Human Resource')
            ->login()
            ->colors([
                'primary' => Color::Amber,
            ])
            ->plugins([
                DashStackThemePlugin::make(),
            ])
            ->resources([
                ResLocationResource::class,
                ResBranchResource::class,
            ])
            ->discoverResources(in: base_path('Modules/HumanResource/app/Filament/Resources'), for: 'Modules\\HumanResource\\Filament\\Resources')
            ->discoverPages(in: base_path('Modules/HumanResource/Filament/Pages'), for: 'Modules\\HumanResource\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: base_path('Modules/HumanResource/app/Filament/Widgets'), for: 'Modules\\HumanResource\\Filament\\Widgets')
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
//            ->topNavigation()
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
