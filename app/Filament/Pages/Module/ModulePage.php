<?php

namespace App\Filament\Pages\Module;
use App\Models\EzTypes\EzTypeModule;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Nwidart\Modules\Facades\Module;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Symfony\Component\Process\Process;
use TomatoPHP\FilamentIcons\Components\IconPicker;

//https://github.com/filamentphp/filament/discussions/9012
class ModulePage extends Page implements HasTable
{
    use InteractsWithTable;

    protected $listeners = ['pluginRefresh' => '$refresh'];

    public static ?string $navigationIcon = 'heroicon-o-squares-plus';
    public static string $view = 'filament-ir-modules.pages.plugins';

    public function getTitle(): string
    {
        return trans('filament-ir-modules::messages.modules.title');
    }

    public static function getNavigationLabel(): string
    {
        return trans('filament-ir-modules::messages.modules.title');
    }

    public static function getNavigationGroup(): ?string
    {
//        return trans('filament-ir-modules::messages.group');
        return "System";
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(EzTypeModule::query())
            ->content(function () {
                return view('filament-ir-modules.pages.table');
            })
            ->paginationPageOptions([
                9,
                18,
                36,
                72,
            ])
            ->columns([
                TextColumn::make('name')
                    ->label(trans('filament-ir-modules::messages.modules.form.name'))
                    ->searchable(),
            ]);
    }

    public function disableAction(): Action
    {
        return Action::make('disableAction')
            ->iconButton()
            ->icon('heroicon-s-x-circle')
            ->color('danger')
            ->tooltip(trans('filament-ir-modules::messages.modules.actions.disable'))
            ->requiresConfirmation()
            ->action(function (array $arguments) {
                $module = Module::find($arguments['item']['module_name']);
                $module?->disable();

                Notification::make()
                    ->title(trans('filament-ir-modules::messages.modules.notifications.disabled.title'))
                    ->body(trans('filament-ir-modules::messages.modules.notifications.disabled.body'))
                    ->success()
                    ->send();

                $this->redirect(static::getUrl());

            });
    }

    public function deleteAction(): Action
    {
        return Action::make('deleteAction')
            ->visible(function (array $arguments) {
                $module = Module::find($arguments['item']['module_name']);
                if(str($module->getPath())->contains('vendor')){
                    return false;
                }
                else {
                    return true;
                }
            })
            ->iconButton()
            ->icon('heroicon-s-trash')
            ->color('danger')
            ->tooltip(trans('filament-ir-modules::messages.modules.actions.delete'))
            ->requiresConfirmation()
            ->action(function (array $arguments) {
                $module = Module::find($arguments['item']['module_name']);
                $module?->delete();

                Notification::make()
                    ->title(trans('filament-ir-modules::messages.modules.notifications.deleted.title'))
                    ->body(trans('filament-ir-modules::messages.modules.notifications.deleted.body'))
                    ->success()
                    ->send();

                $this->redirect(static::getUrl());
            });
    }

    public function activeAction(): Action
    {
        return Action::make('activeAction')
            ->iconButton()
            ->icon('heroicon-s-check-circle')
            ->tooltip(trans('filament-ir-modules::messages.modules.actions.active'))
            ->color('success')
            ->requiresConfirmation()
            ->action(function (array $arguments) {
                if(!class_exists(json_decode($arguments['item']['providers'])[0])){
                    Notification::make()
                        ->title(trans('filament-ir-modules::messages.modules.notifications.autoload.title'))
                        ->body(trans('filament-ir-modules::messages.modules.notifications.autoload.body'))
                        ->danger()
                        ->send();
                    return;
                }
                $module = Module::find($arguments['item']['module_name']);
                $module?->enable();

                Notification::make()
                    ->title(trans('filament-ir-modules::messages.modules.notifications.enabled.title'))
                    ->body(trans('filament-ir-modules::messages.modules.notifications.enabled.body'))
                    ->success()
                    ->send();

                $this->redirect(static::getUrl());

            });
    }

    public function getHeaderActions(): array
    {
        if((bool)config('filament-ir-modules.allow_create')){
            return [
                Action::make('create')
                    ->label(trans('filament-ir-modules::messages.modules.create'))
                    ->icon('heroicon-o-plus')
                    ->form([
                        TextInput::make('name')
                            ->label(trans('filament-ir-modules::messages.modules.form.name'))
                            ->placeholder(trans('filament-ir-modules::messages.modules.form.name-placeholder'))
                            ->required(),
                        Textarea::make('description')
                            ->label(trans('filament-ir-modules::messages.modules.form.description'))
                            ->placeholder(trans('filament-ir-modules::messages.modules.form.description-placeholder'))
                            ->required(),
                        ColorPicker::make('color')
                            ->label(trans('filament-ir-modules::messages.modules.form.color'))
                            ->required(),
                        IconPicker::make('icon')
                            ->label(trans('filament-ir-modules::messages.modules.form.icon'))
                            ->required()
                    ])
                    ->action(fn (array $data) => $this->createPlugin($data)),
                ActionGroup::make([
                    Action::make('import')
                        ->label(trans('filament-ir-modules::messages.modules.import'))
                        ->icon('heroicon-o-arrow-up-on-square')
                        ->form([
                            FileUpload::make('file')
                                ->label(trans('filament-ir-modules::messages.modules.form.file'))
                                ->acceptedFileTypes([
                                    'application/zip',
                                    'application/x-zip',
                                    'application/octet-stream',
                                    'application/x-zip-compressed',
                                ])
                                ->required()
                                ->storeFiles(false)
                        ])
                        ->action(fn (array $data) => $this->importPlugin($data)),
                    Action::make('enable')
                        ->requiresConfirmation()
                        ->label(trans('filament-ir-modules::messages.modules.enable'))
                        ->icon('heroicon-o-check-circle')
                        ->action(function (array $data){
                            collect(Module::all())->each(fn($module) => $module->enable());

                            $this->redirect(static::getUrl());
                        }),
                    Action::make('disable')
                        ->requiresConfirmation()
                        ->label(trans('filament-ir-modules::messages.modules.disable'))
                        ->icon('heroicon-o-x-circle')
                        ->action(fn (array $data) => collect(Module::all())->each(fn($module) => $module->disable())),
                ])
            ];
        }

        return [];

    }

    public function importPlugin(array $data)
    {
        $zip = new \ZipArchive();
        $res = $zip->open($data['file']->getRealPath());

        if ($res === true) {
            $zip->extractTo(base_path('Modules'));
            if(File::exists(base_path('Modules/__MACOSX'))){
                File::deleteDirectory(base_path('Modules/__MACOSX'));
            }

            $zip->close();

            Notification::make()
                ->title(trans('filament-ir-modules::messages.modules.notifications.import.title'))
                ->body(trans('filament-ir-modules::messages.modules.notifications.import.body'))
                ->success()
                ->send();

            $this->redirect(static::getUrl());

        }
    }

    public function createPlugin(array $data)
    {
        $name = Str::studly($data['name']);
        $checkIfPluginExists = Module::find(Str::of($name)->camel()->ucfirst()->toString());
        if($checkIfPluginExists){
            Notification::make()
                ->title(trans('filament-ir-modules::messages.modules.notifications.exists.title'))
                ->body(trans('filament-ir-modules::messages.modules.notifications.exists.body'))
                ->danger()
                ->send();
            return;
        }

        $params = '--desc=\''.$data['description'].'\' --color=\''.$data['color'].'\' --icon=\''.$data['icon'].'\'';

        Artisan::call('ir-module:make \'' . $name.'\' '.$params);
//        $this->dump_autoload();

        Notification::make()
            ->title(trans('filament-ir-modules::messages.modules.notifications.created.title'))
            ->body(trans('filament-ir-modules::messages.modules.notifications.created.body'))
            ->success()
            ->send();

        $this->redirect(static::getUrl());
    }

    private function dump_autoload()
    {
        $process = new Process(['composer', 'dump-autoload', '-o']);
        $process->setWorkingDirectory(base_path());
        $process->start();
        //Block before command is finished sending (still async)
        while($process->isRunning()){}

        if(!$process->isSuccessful()){
            $exception = new ProcessFailedException($process);
            Notification::make()
                ->title($exception)
                ->body(trans('filament-ir-modules::messages.modules.notifications.created.body'))
                ->danger()
                ->send();
        }else{
            Notification::make()
                ->title(trans('filament-ir-modules::messages.modules.notifications.created.title'))
                ->body(trans('filament-ir-modules::messages.modules.notifications.created.body'))
                ->success()
                ->send();
        }

//        try {
//            $process->mustRun();
//            sleep(3);
//            Notification::make()
//                ->title($process->getOutput())
//                ->body(trans('filament-ir-modules::messages.modules.notifications.created.body'))
//                ->success()
//                ->send();
//        } catch (ProcessFailedException $e) {
//            Notification::make()
//                ->title($e->getMessage())
//                ->body(trans('filament-ir-modules::messages.modules.notifications.created.body'))
//                ->danger()
//                ->send();
//        }
    }
}
