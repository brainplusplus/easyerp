<?php

namespace App\Activators;
use App\Models\InternalResources\Modules\IrModule;
use Nwidart\Modules\Contracts\ActivatorInterface;
use Nwidart\Modules\Module;
use Illuminate\Support\Facades\File;
use Illuminate\Config\Repository as Config;
use Illuminate\Container\Container;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Filesystem\Filesystem;
class DatabaseIrModuleActivator implements ActivatorInterface
{

    private Container $app;
    /**
     * Array of modules activation statuses
     *
     * @var array
     */
    private $modulesStatuses;

    /**
     * File used to store activation statuses
     *
     * @var string
     */
    private $statusesFile;

    public function __construct(Container $app)
    {
        $this->app = $app;
        $config = $this->app->get('config');
//        dd(config('modules.activators')[config('modules.activator')]['statuses-file']);
        $this->statusesFile = config('modules.activators')[config('modules.activator')]['statuses-file'];
        $this->modulesStatuses = $this->readJson();
    }

    public function enable(Module $module): void
    {
        $this->setActive($module, true);
    }

    public function disable(Module $module): void
    {
        $this->setActive($module, false);
    }

    public function hasStatus(Module|string $module, bool $status): bool
    {
        $name = $module instanceof Module ? $module->getName() : $module;

        $moduleStatus = $this->getModuleStatus($name);
        return $moduleStatus === $status;
    }

    public function setActive(Module $module, bool $active): void
    {
        $this->updateDatabase($module->getName(), $active);
        $this->updateJsonFile($module->getName(), $active);
    }

    public function setActiveByName(string $name, bool $active): void
    {
        $this->updateDatabase($name, $active);
        $this->updateJsonFile($name, $active);
    }

    public function delete(Module $module): void
    {
        // Here you can implement the deletion logic if needed
        if (! isset($this->modulesStatuses[$module->getName()])) {
            return;
        }
        IrModule::where('name', $module->getName())->delete();
        unset($this->modulesStatuses[$module->getName()]);
        $this->writeJson();
    }

    public function reset(): void
    {
        // Here you can implement the reset logic if needed
        if ($this->app->get('files')->exists($this->statusesFile)) {
            $this->app->get('files')->delete($this->statusesFile);
        }
        $this->modulesStatuses = [];
    }

    /**
     * Writes the activation statuses in a file, as json
     */
    private function writeJson(): void
    {
        $this->app->get('files')->put($this->statusesFile, json_encode($this->modulesStatuses, JSON_PRETTY_PRINT));
    }

    /**
     * Reads the json file that contains the activation statuses.
     *
     */
    private function readJson(): array
    {
        if (! $this->app->get('files')->exists($this->statusesFile)) {
            return [];
        }

        return $this->app->get('files')->json($this->statusesFile);
    }

    protected function updateDatabase(string $moduleName, bool $active): void
    {
        $moduleRow = IrModule::where('name', $moduleName)->first();
        if($moduleRow){
            $moduleRow->active = $active;
            $moduleRow->save();
        }else{
            $moduleRow = json_decode(File::get(module_path($moduleName,"/module.json")), true);
            $moduleRow['active'] = $active;
            IrModule::create($moduleRow);
        }
    }

    protected function updateJsonFile(string $moduleName, bool $active): void
    {
        $modulesStatus = $this->getModulesStatus();
        $modulesStatus[$moduleName] = $active;
        File::put($this->statusesFile, json_encode($modulesStatus, JSON_PRETTY_PRINT));
    }

    protected function getModulesStatus(): array
    {
        if (!File::exists($this->statusesFile)) {
            return [];
        }

        return json_decode(File::get($this->statusesFile), true);
    }

    protected function getModuleStatus(string $moduleName): ?bool
    {
        $modulesStatus = $this->getModulesStatus();
        return $modulesStatus[$moduleName] ?? null;
    }
}
