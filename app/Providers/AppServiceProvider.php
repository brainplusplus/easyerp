<?php

namespace App\Providers;

use App\Enhancements\Macro;
use App\Filament\Plugins\DashStackTheme\DashStackThemeServiceProvider;
use App\Helpers\IrModuleHelper;
use App\Helpers\StringHelper;
use App\Models\EzTypes\EzTypeModule;
use App\Providers\Auth\CachedEloquentUserProvider;
use BezhanSalleh\PanelSwitch\PanelSwitch;
use Filament\Facades\Filament;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Colors\Color;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Facades\FilamentView;
use Illuminate\Database\Schema\Grammars\PostgresGrammar;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Fluent;
use Illuminate\Support\ServiceProvider;
use Modules\Inventory\Providers\InventoryServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $moduleList = IrModuleHelper::getModuleList();
        foreach ($moduleList as $moduleName => $active) {
            if ($active) {
                $modulePanelProviderClass = IrModuleHelper::getClassByModuleName($moduleName);
                if (class_exists($modulePanelProviderClass)) {
                    $this->app->register(IrModuleHelper::getClassByModuleName($moduleName));
                }
            }
        }
        $this->app->register(\App\Providers\Filament\AdminPanelProvider::class);

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Macro::boot();
        //https://codecourse.com/articles/caching-authenticated-users-in-laravel
        Auth::provider('cachedEloquent', function (Application $app, array $config) {
            return new CachedEloquentUserProvider(
                $app['hash'],
                $config['model']
            );
        });

        PostgresGrammar::macro('typeNumeric', function (Fluent $column) {
            if ($column->precision && $column->scale) {
                return "numeric({$column->precision}, {$column->scale})";
            }
            return "numeric";
        });

        app('translator')->addNamespace('filament-ir-modules', lang_path() . '/filament-ir-modules/');
        //
        $allModule = IrModuleHelper::getModuleMetaList();
        $moduleLabels = [];
        $moduleIcons = [];
        $moduleColors = [];
        foreach ($allModule as $module) {
            $module = (object)$module;
            $moduleLabels[$module->id] = StringHelper::coalesceEmpty($module->description, $module->id);
            $moduleIcons[$module->id] = StringHelper::coalesceEmpty($module->icon, 'heroicon-o-tv');
            $moduleColors[$module->id] = StringHelper::coalesceEmpty($module->color, '#a82424');
        }
        PanelSwitch::configureUsing(function (PanelSwitch $panelSwitch) use ($moduleLabels, $moduleIcons) {
            $panelSwitch->labels($moduleLabels);
            $panelSwitch->icons($moduleIcons);
//                $panelSwitch->modalHeading('Available Panels');
            //            $panelSwitch->modalWidth('sm');
//                $panelSwitch->modalWidth('2xl');
            //            $panelSwitch->slideOver()->modalWidth('sm');
            $panelSwitch->simple();

        });
        FilamentAsset::register([
            // Or via CDN
            Css::make('tabulator-css', 'https://unpkg.com/tabulator-tables@5.4.3/dist/css/tabulator.min.css'),
            Js::make('tabulator-js', 'https://unpkg.com/tabulator-tables@5.4.3/dist/js/tabulator.min.js'),
            Js::make('sweetalert2', 'https://cdn.jsdelivr.net/npm/sweetalert2@11'),
            Css::make('custom-css', __DIR__ . '/../../resources/css/custom.css'),
        ]);

        FilamentView::registerRenderHook(
            'panels::scripts.after',
            fn(): string => Blade::render('
                        <script>
                            if(localStorage.getItem(\'theme\') === null) {
                                localStorage.setItem(\'theme\', \'dark\')
                            }
                        </script>'
            ),
        );
        InventoryServiceProvider::bootObservers();

    }
}
