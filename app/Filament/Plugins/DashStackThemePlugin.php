<?php

namespace App\Filament\Plugins;


use Filament\Contracts\Plugin;
use Filament\Panel;

class DashStackThemePlugin implements Plugin
{
    public static function make(): self
    {
        return new self;
    }

    public function getId(): string
    {
        return 'nuxtifyts/filament-dash-stack-theme';
    }

    public function register(Panel $panel): void
    {
        $panel
            ->colors([
                'primary' => config('filament-dash-stack-theme.default-colors.primary'),
            ])
            ->sidebarCollapsibleOnDesktop(config('filament-dash-stack-theme.side-bar-collapsable-on-desktop'))
            ->collapsibleNavigationGroups(config('filament-dash-stack-theme.collapsible-navigation-groups'))
            ->breadcrumbs(config('filament-dash-stack-theme.breadcrumbs'))
            ->viteTheme('resources/vendor/nuxtifyts/dash-stack-theme/resources/css/theme.css')
            ;

        if (config('filament-dash-stack-theme.use-default-font')) {
            $panel->font('Nunito Sans');
        }
    }

    public function boot(Panel $panel): void
    {
        //
    }

    public const Blue = [
        50 => '232, 240, 255',
        100 => '204, 221, 255',
        200 => '153, 187, 255',
        300 => '102, 153, 255',
        400 => '77, 128, 255',
        500 => '72, 128, 255',
        600 => '64, 115, 230',
        700 => '51, 90, 179',
        800 => '38, 64, 128',
        900 => '26, 43, 85',
        950 => '13, 21, 43',
    ];
}
