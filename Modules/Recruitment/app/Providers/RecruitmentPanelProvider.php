<?php

namespace Modules\Recruitment\Providers;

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
use Leandrocfe\FilamentApexCharts\FilamentApexChartsPlugin;
use Modules\HumanResource\Filament\Resources\HrDepartmentResource;
use Modules\HumanResource\Filament\Resources\HrJobResource;
use Modules\HumanResource\Models\HrDepartment;
use Modules\HumanResource\Models\HrJob;
use Modules\Marketing\Filament\Resources\UtmMediumResource;
use Modules\Marketing\Filament\Resources\UtmSourceResource;
use Modules\Recruitment\Filament\Pages\ManageRecruitment;

class RecruitmentPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
//            ->default()
            ->id('recruitment')
            ->path('recruitment')
            ->brandName('Recruitment')
            ->login()
            ->colors([
                'primary' => Color::Amber,
            ])
            ->plugins([
                DashStackThemePlugin::make(),
                FilamentApexChartsPlugin::make(),
            ])
            ->resources([
                UtmSourceResource::class,
                UtmMediumResource::class,
                ResLocationResource::class,
                ResBranchResource::class,
            ])
            ->resources([HrDepartmentResource::class, HrJobResource::class])
            ->discoverResources(in: base_path('Modules/Recruitment/app/Filament/Resources'), for: 'Modules\\Recruitment\\Filament\\Resources')
            ->discoverPages(in: base_path('Modules/Recruitment/Filament/Pages'), for: 'Modules\\Recruitment\\Filament\\Pages')
            ->pages([
                ManageRecruitment::class,
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: base_path('Modules/Recruitment/app/Filament/Widgets'), for: 'Modules\\Recruitment\\Filament\\Widgets')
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
