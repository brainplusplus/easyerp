<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EzTypeModelResource\Pages;
use App\Filament\Resources\EzTypeModelResource\RelationManagers;
use App\Helpers\IrModuleHelper;
use App\Helpers\UrlHelper;
use App\Models\Resources\ResAdministrativeDivision;
use App\Models\EzTypes\EzTypeModel;
use App\Traits\Resources\GeneratesCleanModelLabel;
use Awcodes\TableRepeater\Components\TableRepeater;
use Awcodes\TableRepeater\Header;
use App\Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Enums\MaxWidth;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use RalphJSmit\Livewire\Urls\Facades\Url;


//https://codebrisk.com/blog/getting-the-current-and-previous-urls-in-laravel-livewire
//https://dev.to/rmitesh/access-parent-component-value-from-the-repeater-in-filament-4526
//https://github.com/filamentphp/filament/discussions/13155
class EzTypeModelResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = EzTypeModel::class;

    protected static ?string $navigationGroup = 'System';


    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static ?string $slug = 'ez-type-model/{type?}/{module_name?}';

    public static string $currentUrl;
    public static string $currentType = 'all';
    public static string $currentModuleName = 'All';

    public static function form(Form $form): Form
    {
        $typeForm = Forms\Components\Radio::make('type')
            ->label('Type')
            ->options([
                'main' => 'Main',
                'module' => 'Module',
            ])
            ->reactive()
            ->inline();
        $moduleNameForm = Forms\Components\Select::make('module_name')
            ->label('Module Name')
            ->options(function (callable $get) {
                $type = $get('type');
                if ($type == "main") {
                    return ['App' => 'App'];
                } else {
                    $moduleList = IrModuleHelper::getModuleList();
                    $array = [];
                    foreach ($moduleList as $moduleName => $active) {
                        $array[$moduleName] = $moduleName;
                    }
                    return $array;
                }
            })
            ->selectablePlaceholder(false)
            ->reactive()
            ->required();
        $extraAttributes = [];
        $defaultType = "main";
        $defaultModuleName = "";
        $type = self::getParameterUrl('type');
        $moduleName = self::getParameterUrl('module_name');
        if ($type != "all") {
            $typeForm = $typeForm->disableOptionWhen(true);
            $moduleNameForm = $moduleNameForm->disableOptionWhen(true);
            if ($type == "main") {
                $defaultType = "main";
                $defaultModuleName = "App";
            } else {
                $defaultType = "module";
                $defaultModuleName = $moduleName;
            }
        } else {
            $typeForm = $typeForm->disableOptionWhen(false);
            $moduleNameForm = $moduleNameForm->disableOptionWhen(false)
                ->searchable();
        }
        $typeForm = $typeForm->default($defaultType);
        $moduleNameForm = $moduleNameForm->default($defaultModuleName);

        return $form
            ->schema([
                $typeForm,
                $moduleNameForm,
                Forms\Components\TextInput::make('label_namespace')->prefix(function (callable $get, $set) {
                    $type = $get('type');
                    $moduleName = $get('module_name');
                    $currentNamespace = $get('label_namespace');
                    $namespace = "";
                    if ($type == "main") {
                        $namespace = "App\\Models";
                        $set('module_name', "App");
                    }else{
                        $moduleList = IrModuleHelper::getModuleList();
                        $defaultModuleName = $moduleName;
                        if(empty($defaultModuleName) || $defaultModuleName == "App"){
                            foreach ($moduleList as $moduleName => $active) {
                                $defaultModuleName = $moduleName;
                                break;
                            }
                        }
                        $set('module_name', $defaultModuleName);
                        $namespace = "Modules\\{$moduleName}\\Models";
                    }
                    if(!empty($currentNamespace)){
                        $namespace .= "\\";
                    }
                    $set('namespace', $namespace.$currentNamespace);
                    return $namespace;
                })
                ->debounce(100)
                ->columnSpanFull(),
                Forms\Components\Hidden::make('namespace'),
                Forms\Components\TextInput::make('name')->reactive()
                    ->afterStateUpdated(function (callable $set, $state, $get) {
                        $name = $state;
                        $table_name = Str::snake($name);
                        $set('table_name', $table_name);
                }),
                Forms\Components\TextInput::make('table_name'),
                Forms\Components\TextInput::make('label')->columnSpanFull(),
                Forms\Components\Radio::make('pk_trait')->options([
                    'Manual' => 'Manual',
                    'OrderedUUID' => 'Ordered UUID',
                    'FromCodeUUID' => 'From Code UUID',
                    'FromCompanyIdCodeUUID' => 'From Company ID Code UUID',
                    'FromFieldsForUUID' => 'From Fields For UUID',
                ])
                    ->default('OrderedUUID')
                    ->reactive()
                    ->inline(),
                Select::make('pk_trait_fields')->label('PK Trait Fields (From Fields For UUID')
                    ->disabled(function (callable $set, $state, $get) {
                        $pk_trait = $get('pk_trait');
                        return $pk_trait != "FromFieldsForUUID";
                    })
                    ->options(function (callable $get) {
                    // Dapatkan semua nilai 'name' dari repeater 'columns'
                    return collect($get('columns'))
                        ->pluck('name')
                        ->filter()
                        ->toArray();
                }),
                TableRepeater::make('columns')->label('Columns')
                    ->headers([
                        Header::make('name')->label('Name')->width('150px'),
                        Header::make('label')->label('Label')->width('150px'),
                        Header::make('type')->label('Type')->width('150px'),
                        Header::make('form')->label('Form')->width('150px'),
                        Header::make('length')->label('Length')->width('50px'),
                        Header::make('precision')->label('Precision')->width('50px'),
                        Header::make('scale')->label('Scale')->width('50px'),
                        Header::make('default')->label('Default')->width('150px'),
                        Header::make('nullable')->label('Nullable?')->width('50px'),
                        Header::make('primary')->label('PK?')->width('50px'),
                        Header::make('unique')->label('Unique?')->width('50px'),
                        Header::make('index')->label('Index?')->width('50px'),
                    ])
                    ->stackAt(MaxWidth::Medium)
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Name')
                            ->required()
                            ->debounce(500)
                            ->afterStateUpdated(function (callable $set, $state, $get) {
                                // Dapatkan semua nilai 'name' dari repeater 'columns'
                                $names = collect($get('../../columns'))
                                    ->pluck('name')
                                    ->filter()
                                    ->toArray();

                                // Update opsi pilihan di 'relations'
                                $set('../../pk_trait_fields', $names);
                                $set('../../relations.*.foreign', $names);
                                $set('../../triggers.*.foreign', $names);
                                $set('../../triggers.*.column', $names);
                            }),
                        Forms\Components\TextInput::make('label')
                            ->label('Label')
                            ->required(),
                        Forms\Components\Select::make('type')
                            ->label('Type')
                            ->options([
                                'bigInteger' => 'bigint',
                                'bigIncrements' => 'bigIncrements',
                                'boolean' => 'boolean',
                                'binary' => 'bytea',
                                'char' => 'character',
                                'string' => 'string',
                                'date' => 'date',
                                'double' => 'double precision',
                                'integer' => 'integer',
                                'json' => 'json',
                                'jsonb' => 'jsonb',
                                'decimal' => 'numeric',
                                'float' => 'real',
                                'increments' => 'serial',
                                'smallInteger' => 'smallint',
                                'smallIncrements' => 'smallIncrements',
                                'text' => 'text',
                                'time' => 'time',
                                'timestamp' => 'timestamp',
                                'timestampTz' => 'timestamp with time zone',
                                'uuid' => 'uuid',
                            ])
                            ->selectablePlaceholder(false)
                            ->searchable()
                            ->required(),
                        Forms\Components\Select::make('form')
                            ->label('Form')
                            ->options([
                                'bigInteger' => 'bigint',
                                'bigIncrements' => 'bigIncrements',
                                'boolean' => 'boolean',
                                'binary' => 'bytea',
                                'char' => 'character',
                                'string' => 'string',
                                'date' => 'date',
                                'double' => 'double precision',
                                'integer' => 'integer',
                                'json' => 'json',
                                'jsonb' => 'jsonb',
                                'decimal' => 'numeric',
                                'float' => 'real',
                                'increments' => 'serial',
                                'smallInteger' => 'smallint',
                                'smallIncrements' => 'smallIncrements',
                                'text' => 'text',
                                'time' => 'time',
                                'timestamp' => 'timestamp',
                                'timestampTz' => 'timestamp with time zone',
                                'uuid' => 'uuid',
                            ])
                            ->selectablePlaceholder(false)
                            ->searchable()
                            ->required(),
                        Forms\Components\TextInput::make('length')
                            ->label('Length')
                            ->numeric(),
                        Forms\Components\TextInput::make('precision')
                            ->label('Precision')
                            ->numeric(),
                        Forms\Components\TextInput::make('scale')
                            ->label('Scale')
                            ->numeric(),
                        Forms\Components\TextInput::make('default')
                            ->label('Default'),
                        Forms\Components\Checkbox::make('nullable')
                            ->label('Nullable?'),
                        Forms\Components\Checkbox::make('primary')
                            ->label('PK?'),
                        Forms\Components\Checkbox::make('unique')
                            ->label('Unique?'),
                        Forms\Components\Checkbox::make('index')
                            ->label('Index?'),
                    ])->rules(['required', 'array', 'min:1'])
                    ->validationMessages(['required' => 'Form ini harus diisi.', 'min' => 'Form Wajib diisi'])
                    ->default([
                        ['name' => 'id', 'label' => 'ID', 'type' => 'uuid', 'primary' => true, 'nullable' => false],
                    ],)
                    ->columnSpanFull(),
//                TableRepeater::make('relations')->label('Relations')
//                    ->headers([
//                        Header::make('name')->label('Name')->width('100px'),
//                        Header::make('type')->label('Type')->width('100px'),
//                        Header::make('entity')->label('Entity')->width('150px'),
//                        Header::make('model')->label('Model')->width('100px'),
//                        Header::make('key')->label('Key')->width('100px'),
//                        Header::make('foreign_key')->label('Foreign Key')->width('100px'),
//                    ])
//                    ->streamlined()
                    Forms\Components\Repeater::make('relations')->label('Relations')
                    ->defaultItems(0)
                    ->columns(3)
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Name')
                            ->required(),
                        Forms\Components\Select::make('type')
                            ->label('Type')
                            ->options([
                                'hasMany' => 'hasMany',
                                'hasOne' => 'hasOne',
                                'belongsTo' => 'belongsTo',
                                'belongsToMany' => 'belongsToMany',
                            ])
                            ->required(),
                        Forms\Components\Select::make('entity')
                            ->label('Entity')
                            ->options(function (callable $get) {
                                $modelList = IrModuleHelper::getAllModels();
                                $array = [];
                                foreach ($modelList as $model) {
                                    $array[$model] = $model;
                                }
                                return $array;
                            })
                            ->searchable()
                            ->reactive()
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                                $array = explode('\\', $state);
                                $set('model', Str::snake($array[count($array) - 1]));
                            })
                            ->required(),
                        Forms\Components\TextInput::make('model')
                            ->label('Model')
                            ->required(),
                        Forms\Components\TextInput::make('key')
                            ->label('Key')
                            ->default('id')
                            ->required(),
                        Forms\Components\Select::make('foreign')
                            ->label('Foreign Key')
                            ->required()
                            ->options(function (callable $get) {
                                // Dapatkan semua nilai 'name' dari repeater 'columns'
                                return collect($get('../../columns'))
                                    ->pluck('name')
                                    ->filter()
                                    ->toArray();
                            }),
                    ])
                    ->columnSpanFull(),
                Forms\Components\Repeater::make('triggers')->label('Triggers (JSON)')
                    ->defaultItems(0)
                    ->columns(2)
                    ->schema([
                        Forms\Components\Select::make('entity')
                            ->label('Entity')
                            ->options(function (callable $get) {
                                $modelList = IrModuleHelper::getAllModels();
                                $array = [];
                                foreach ($modelList as $model) {
                                    $array[$model] = $model;
                                }
                                return $array;
                            })
                            ->searchable()
                            ->reactive()
                            ->afterStateUpdated(function (Get $get, Set $set, ?string $old, ?string $state) {
                                $array = explode('\\', $state);
                                $set('model', Str::snake($array[count($array) - 1]));
                            })
                            ->required(),
                        Forms\Components\TextInput::make('model')
                            ->label('Model')
                            ->required(),
                        Forms\Components\TextInput::make('key')
                            ->label('Key')
                            ->default('id')
                            ->required(),
                        Forms\Components\Select::make('foreign')
                            ->label('Foreign Key')
                            ->required()
                            ->options(function (callable $get) {
                                // Dapatkan semua nilai 'name' dari repeater 'columns'
                                return collect($get('../../columns'))
                                    ->pluck('name')
                                    ->filter()
                                    ->toArray();
                            }),
                        Forms\Components\Select::make('column')
                            ->label('JSON Column')
                            ->required()
                            ->options(function (callable $get) {
                                // Dapatkan semua nilai 'name' dari repeater 'columns'
                                return collect($get('../../columns'))
                                    ->pluck('name')
                                    ->filter()
                                    ->toArray();
                            }),
                        Forms\Components\Checkbox::make('is_active')
                    ])
                    ->columnSpanFull(),
                    Forms\Components\CheckboxList::make('option')
                    ->label('Options')
                    ->options([
                        "timestamps" => "timestamps",
                        "timestamps_by" => "timestamps_by",
                        "soft_deletes" => "soft_deletes",
                        "soft_deletes_by" => "soft_deletes_by",
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->searchable(),
                Tables\Columns\TextColumn::make('module_name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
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
            ])->modifyQueryUsing(function(Builder $query){
                $type = self::getParameterUrl('type');
                return $type == "all" ? $query:$query
                    ->where('type', self::getParameterUrl('type'))
                    ->where('module_name', self::getParameterUrl('module_name'))
                    ->withoutGlobalScopes();
            });
    }

    public static function getRelations(): array
    {
        return [
            //
            RelationManagers\FormsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEzTypeModelArrays::route('/'),
            'create' => Pages\CreateEzTypeModelArray::route('/create'),
            'view' => Pages\ViewEzTypeModelArray::route('/{record}'),
            'edit' => Pages\EditEzTypeModelArray::route('/{record}/edit'),
        ];
    }

    public static function getParameterUrl2($parameter)
    {
        $result = null;
        $urlPath = parse_url(Url::current(), PHP_URL_PATH);
        $urlParts = explode('/', trim($urlPath, '/'));

        // Find the parameter based on your slug pattern
        $slugPattern = ['ez-type-model', 'type', 'module_name'];
        $parameterIndex = array_search($parameter, $slugPattern);

        if ($parameterIndex !== false && isset($urlParts[$parameterIndex + 1])) {
            $result = $urlParts[$parameterIndex + 1];
        }

//        $json = json_encode($result);
//        Notification::make()
//        ->title($json)
//        ->body($json)
//        ->success()
//        ->send();
        return Route::current()->parameter($parameter);
    }

    public static function getCurrentUrl(){
        if(empty(self::$currentUrl)){
            self::$currentUrl = request()->fullUrlWithQuery(request()->query());
            if(str_contains(self::$currentUrl, 'livewire')) {
                self::$currentUrl = Url::current();
            }
        }
        return self::$currentUrl;
    }

    public static function getParameterUrl($parameter) {
        $url = self::getCurrentUrl();
        $value = UrlHelper::getValueUrlSegment($url, self::$slug, $parameter);
        return $value;
    }

    public static function getUrl(string $name = 'index', array $parameters = [], bool $isAbsolute = true, ?string $panel = null, $tenant = null): string
    {
        if (!isset($parameters['type'])) {
            $parameters['type'] = self::$currentType;
        }

        if (!isset($parameters['module_name'])) {
            $parameters['module_name'] = self::$currentModuleName;
        }

        return parent::getUrl($name, $parameters, $isAbsolute, $panel, $tenant);
    }
}
