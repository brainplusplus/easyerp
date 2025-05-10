<?php

namespace App\Filament\Pages\Module;
use App\Models\EzTypes\EzTypeModel;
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
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
//https://github.com/filamentphp/filament/discussions/9012
class EzTypeModelPage extends Page implements HasTable
{
    use InteractsWithTable;

    protected $listeners = ['pluginRefresh' => '$refresh'];

    public static ?string $navigationIcon = 'heroicon-o-squares-plus';
    public static string $view = 'filament-ir-modules.pages.plugins';
    protected static ?string $slug = 'ez-type-model-page/{type?}/{name?}';
//    protected static bool $shouldRegisterNavigation = false;

    public function getTitle(): string
    {
        return trans('filament-ir-modules::messages.modules.title')."-EzType";
    }

    public static function getNavigationLabel(): string
    {
        return trans('filament-ir-modules::messages.modules.title')."-EzType";
    }

    public static function getNavigationGroup(): ?string
    {
//        return trans('filament-ir-modules::messages.group');
        return 'System';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(EzTypeModel::query())
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('module_name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

}
