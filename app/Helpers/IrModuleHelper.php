<?php

namespace App\Helpers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Nwidart\Modules\Facades\Module;
use Symfony\Component\Finder\SplFileInfo;
class IrModuleHelper
{
    public static function getStatusesFile()
    {
        return config('modules.activators')[config('modules.activator')]['statuses-file'];
    }
    public static function getModuleList()
    {
        $statusesFile = self::getStatusesFile();
        if (! File::exists($statusesFile)) {
            return [];
        }

        return File::json($statusesFile);
    }

    public static function getModuleMetaList()
    {
        $modules = collect(Module::all())
            ->filter(function ($module){
                if(File::exists($module->getPath())){
                    $info = json_decode(File::get($module->getPath() . "/module.json"));
                    if(isset($info->name)){
                        return true;
                    }
                }

                return false;
            })
            ->map(function ($module){
                $info = json_decode(File::get($module->getPath() . "/module.json"));
                return [
                    "id" => $info->alias,
                    "module_name" => $info->name,
                    "name" => $info->name,
                    "description" => $info->description,
                    "color" => $info->color??null,
                    "placeholder" => $info->placeholder??null,
                    "version" => $info->version??null,
                    "type" => $info->type??null,
                    "icon" => $info->icon??null,
                    "github" => isset($info->github)?$info->github:null,
                    "docs" => isset($info->docs)?$info->docs:null,
                    "active" => Module::find($info->name)->isEnabled(),
                    "providers" => isset($info->providers)?json_encode($info->providers):null,
                ];
            })->toArray();

        return array_values($modules);
    }

    public static function getClassByModuleName($moduleName)
    {
        return sprintf('\Modules\%s\Providers\%sPanelProvider', $moduleName, $moduleName);
    }

    public static function getAllModels()
    {
        $models = array_merge(
            self::findAllModels(app_path('Models')),
//            self::findAllModels(module_path('Modules'))
        );
        $moduleList = self::getModuleList();
        foreach ($moduleList as $module => $active) {
            $models = array_merge($models, self::findAllModels(module_path($module)));
        }
        return $models;
    }

    public static function findAllModels($directory)
    {
        $models = [];
        $files = File::allFiles($directory);

        foreach ($files as $file) {
            // Get the full path and class name
            $class = self::getClassFromFile($file);

            if ($class && self::isSubclassOfModel($class)) {
                $models[] = $class;
            }
        }

        return $models;
    }

    /**
     * Get the fully qualified class name from a file.
     *
     * @param SplFileInfo $file
     * @return string|null
     */
    public static function getClassFromFile(SplFileInfo $file)
    {
        $content = File::get($file->getRealPath());

        // Use regex to find the namespace and class
        if (preg_match('/namespace\s+(.+?);/', $content, $namespaceMatch) &&
            preg_match('/class\s+(\w+)/', $content, $classMatch)) {
            return $namespaceMatch[1] . '\\' . $classMatch[1];
        }

        return null;
    }

    /**
     * Check if a class is a subclass of Illuminate\Database\Eloquent\Model.
     *
     * @param string $class
     * @return bool
     */
    public static function isSubclassOfModel($class)
    {
        return is_subclass_of($class, Model::class);
    }
}
