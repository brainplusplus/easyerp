<?php

namespace App\Providers\Filament;

use App\Filament\Plugins\BreezyCore;
use App\Filament\Plugins\DashStackThemePlugin;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
use App\Filament\Widgets\AccountWidget;
use DiogoGPinto\AuthUIEnhancer\AuthUIEnhancerPlugin;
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

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
//            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName('General Settings')
            ->login()
            ->colors([
//                'primary' => Color::Amber,
                'primary' => \Nuxtifyts\DashStackTheme\Support\Colors\Color::Blue,
            ])
            ->plugins([
                DashStackThemePlugin::make(),
                BreezyCore::make()
                    ->myProfile(
                        shouldRegisterUserMenu: true, // Sets the 'account' link in the panel User Menu (default = true)
                        userMenuLabel: 'My Profile', // Customizes the 'account' link label in the panel User Menu (default = null)
                        shouldRegisterNavigation: true, // Adds a main navigation item for the My Profile page (default = false)
                        navigationGroup: 'Settings', // Sets the navigation group for the My Profile page (default = null)
                        hasAvatars: true, // Enables the avatar upload form component (default = false)
                        slug: 'my-profile' // Sets the slug for the profile page (default = 'my-profile')
                    )
                    ->enableTwoFactorAuthentication(force: false),
//                AuthUIEnhancerPlugin::make()
//                    ->showEmptyPanelOnMobile(false)
//                    ->formPanelPosition('right')
//                    ->formPanelWidth('35%')
//                    ->emptyPanelBackgroundImageOpacity('70%')
//                    ->emptyPanelBackgroundImageUrl('https://img.freepik.com/free-photo/group-excavator-working-construction-site_587448-4947.jpg?t=st=1747284512~exp=1747288112~hmac=84089c3f901d5fb7eeef8953d0bd23db1c55ff3b75464ad8f52068b561b3cbf7&w=1480')

            ])
//            ->theme(public_path('vendor/filament-dash-stack-theme/resources/css/theme.css'))
//            ->viteTheme('public/vendor/nuxtifyts/dash-stack-theme/resources/css/theme.css')
//            ->font('Nunito Sans')
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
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
