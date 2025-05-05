<?php

namespace App\Providers;

use App\Helpers\IrModuleHelper;
use App\Helpers\StringHelper;
use App\Models\EzTypes\EzTypeModule;
use BezhanSalleh\PanelSwitch\PanelSwitch;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->register(\App\Providers\Filament\AdminPanelProvider::class);
        $moduleList = IrModuleHelper::getModuleList();
        foreach ($moduleList as $moduleName => $active) {
            if($active) {
                $modulePanelProviderClass = IrModuleHelper::getClassByModuleName($moduleName);
                if(class_exists($modulePanelProviderClass)){
                    $this->app->register(IrModuleHelper::getClassByModuleName($moduleName));
                }
            }
        }
//        $this->app->register(\Modules\MyModule\Providers\MyModulePanelProvider::class);

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        app('translator')->addNamespace('filament-ir-modules', lang_path() . '/filament-ir-modules/');
        //
        $allModule = IrModuleHelper::getModuleMetaList();
        $moduleLabels = [];
        $moduleIcons = [];
        $moduleColors = [];
        foreach($allModule as $module){
            $module = (object) $module;
            $moduleLabels[$module->id] = StringHelper::coalesceEmpty($module->description,$module->id);
            $moduleIcons[$module->id] = StringHelper::coalesceEmpty($module->icon, 'heroicon-o-tv');
            $moduleColors[$module->id] = StringHelper::coalesceEmpty($module->color, '#a82424');
        }
        PanelSwitch::configureUsing(function (PanelSwitch $panelSwitch) use ($moduleLabels, $moduleIcons) {
                $panelSwitch->labels($moduleLabels);
                $panelSwitch->icons($moduleIcons);
    //            $panelSwitch->modalHeading('Available Panels');
    //            $panelSwitch->modalWidth('sm');
//                $panelSwitch->modalWidth('2xl');
    //            $panelSwitch->slideOver()->modalWidth('sm');
                $panelSwitch->simple();

        });
    }
}
