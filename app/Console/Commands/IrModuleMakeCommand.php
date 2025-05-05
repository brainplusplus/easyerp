<?php

namespace App\Console\Commands;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Nwidart\Modules\Facades\Module;
use Symfony\Component\Filesystem\Filesystem as SymfonyFilesystem;
use Illuminate\Foundation\ComposerScripts;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;
class IrModuleMakeCommand extends Command
{
    protected $signature = 'ir-module:make {name} {--desc=} {--color=} {--icon=}';
    protected $description = 'Create starter module';

    private $studlyName;
    private $studlyNameWithSpaces;
    private $kebabName;
    private $desc;
    private $color;
    private $icon;

    public function handle()
    {
        if (strlen($this->argument('name')) == 0) {
            $this->error("\nModule name cannot be empty.");
        } else {
            $this->studlyName = Str::studly($this->argument('name'));
            $this->kebabName = Str::kebab($this->argument('name'));
            $kebabSplit = explode("-", $this->kebabName);
            foreach ($kebabSplit as $idx => $kebab) {
                $kebabSplit[$idx] = Str::ucfirst($kebab);
            }
            $this->studlyNameWithSpaces = implode(" ", $kebabSplit);
            $this->desc = $this->option('desc') ?? $this->studlyNameWithSpaces. " Module";
            $this->color = $this->option('color') ?? "#007dff";
            $this->icon = $this->option('icon') ?? "heroicon-c-user-circle";
            $this->generate();
        }
        $statusesFile = config('modules.activators')[config('modules.activator')]['statuses-file'];
        $allStatuses = json_decode(File::get($statusesFile), true);
        $allStatuses[$this->studlyName] = true;
        File::put($statusesFile, json_encode($allStatuses, JSON_PRETTY_PRINT));
        $module = Module::find($this->studlyName);
        $module?->enable();
        $this->dump_autoload();
        $this->info('Starter '.$this->argument('name').' module installed successfully.');
    }

    protected function generate()
    {
        $Module     = $this->studlyName;
        $module     = $this->kebabName;
        $targetPath = base_path('Modules/'.$Module);

        //copy folders
        $this->copy(base_path('stubs/ir-module-stubs/base-module'), $targetPath);

        //replace contents
        $this->replaceInFile($targetPath.'/app/Filament/Clusters/BaseModule.php.stub');
        $this->replaceInFile($targetPath.'/app/Filament/BaseModulePlugin.php.stub');
        $this->replaceInFile($targetPath.'/app/Http/Controllers/BaseModuleController.php.stub');
        $this->replaceInFile($targetPath.'/app/Providers/BaseModulePanelProvider.php.stub');
        $this->replaceInFile($targetPath.'/app/Providers/BaseModuleServiceProvider.php.stub');
        $this->replaceInFile($targetPath.'/app/Providers/EventServiceProvider.php.stub');
        $this->replaceInFile($targetPath.'/app/Providers/RouteServiceProvider.php.stub');
        $this->replaceInFile($targetPath.'/config/config.php.stub');
        $this->replaceInFile($targetPath.'/database/seeders/BaseModuleDatabaseSeeder.php.stub');
        $this->replaceInFile($targetPath.'/resources/assets/js/app.js.stub');
        $this->replaceInFile($targetPath.'/resources/assets/saas/app.scss.stub');
        $this->replaceInFile($targetPath.'/resources/layouts/master.blade.php.stub');
        $this->replaceInFile($targetPath.'/resources/views/index.blade.php.stub');
        $this->replaceInFile($targetPath.'/routes/api.php.stub');
        $this->replaceInFile($targetPath.'/routes/web.php.stub');
        $this->replaceInFile($targetPath.'/composer.json.stub');
        $this->replaceInFile($targetPath.'/module.json.stub');
        $this->replaceInFile($targetPath.'/package.json.stub');
        $this->replaceInFile($targetPath.'/vite.config.js.stub');

        //rename
        $this->rename($targetPath.'/app/Filament/Clusters/BaseModule.php.stub', $targetPath.'/app/Filament/Clusters/'.$this->studlyName.'.php');
        $this->rename($targetPath.'/app/Filament/BaseModulePlugin.php.stub', $targetPath.'/app/Filament/'.$this->studlyName.'Plugin.php');
        $this->rename($targetPath.'/app/Http/Controllers/BaseModuleController.php.stub', $targetPath.'/app/Http/Controllers/'.$this->studlyName.'Controller.php');
        $this->rename($targetPath.'/app/Providers/BaseModulePanelProvider.php.stub', $targetPath.'/app/Providers/'.$this->studlyName.'PanelProvider.php');
        $this->rename($targetPath.'/app/Providers/BaseModuleServiceProvider.php.stub', $targetPath.'/app/Providers/'.$this->studlyName.'ServiceProvider.php');
        $this->renameWithRemoveStub($targetPath.'/app/Providers/EventServiceProvider.php.stub');
        $this->renameWithRemoveStub($targetPath.'/app/Providers/RouteServiceProvider.php.stub');
        $this->renameWithRemoveStub($targetPath.'/config/config.php.stub');
        $this->rename($targetPath.'/database/seeders/BaseModuleDatabaseSeeder.php.stub', $targetPath.'/database/seeders/'.$this->studlyName.'DatabaseSeeder.php');
        $this->renameWithRemoveStub($targetPath.'/resources/assets/js/app.js.stub');
        $this->renameWithRemoveStub($targetPath.'/resources/assets/saas/app.scss.stub');
        $this->renameWithRemoveStub($targetPath.'/resources/layouts/master.blade.php.stub');
        $this->renameWithRemoveStub($targetPath.'/resources/views/index.blade.php.stub');
        $this->renameWithRemoveStub($targetPath.'/routes/api.php.stub');
        $this->renameWithRemoveStub($targetPath.'/routes/web.php.stub');
        $this->renameWithRemoveStub($targetPath.'/composer.json.stub');
        $this->renameWithRemoveStub($targetPath.'/module.json.stub');
        $this->renameWithRemoveStub($targetPath.'/package.json.stub');
        $this->renameWithRemoveStub($targetPath.'/vite.config.js.stub');
    }

    protected function rename($path, $target, $type = null)
    {
        $filesystem = new SymfonyFilesystem;
        if ($filesystem->exists($path)) {
            if ($type == 'migration') {
                $timestamp = date('Y_m_d_his_');
                $target = str_replace("create", $timestamp."create", $target);
                $filesystem->rename($path, $target, true);
                $this->replaceInFile($target);
            } else {
                $filesystem->rename($path, $target, true);
            }
        }
    }

    protected function renameWithRemoveStub($path, $type = null)
    {
        $target = str_replace(".stub", "", $path);
        $filesystem = new SymfonyFilesystem;
        if ($filesystem->exists($path)) {
            if ($type == 'migration') {
                $timestamp = date('Y_m_d_his_');
                $target = str_replace("create", $timestamp."create", $target);
                $filesystem->rename($path, $target, true);
                $this->replaceInFile($target);
            } else {
                $filesystem->rename($path, $target, true);
            }
        }
    }

    protected function copy($path, $target)
    {
        $filesystem = new SymfonyFilesystem;
        if ($filesystem->exists($path)) {
            $filesystem->mirror($path, $target);
        }
    }

    protected function replaceInFile($path)
    {
        $types = [
            '$STUDLY_NAME$' => $this->studlyName,
            '$KEBAB_NAME$' => $this->kebabName,
            '$STUDLY_NAME_WITH_SPACES$' => $this->studlyNameWithSpaces,
            '$DESC$' => $this->desc,
            '$COLOR$' => $this->color,
            '$ICON$' => $this->icon,
        ];

        foreach($types as $key => $value) {
            if (file_exists($path)) {
                file_put_contents($path, str_replace($key, $value, file_get_contents($path)));
            }
        }
    }

    private function dump_autoload()
    {
        $process = new Process(['composer', 'dump-autoload', '-o']);
        $process->setWorkingDirectory(base_path());
        $process->setTimeout(null);

        try {
            $process->mustRun();
            $this->info($process->getOutput());
        } catch (ProcessFailedException $e) {
            $this->error($e->getMessage());
        }
        sleep(3);
    }
}
