<?php

namespace App\Filament\Actions;

use App\Filament\Forms\Components\Tabs;
use App\Filament\Tables\Actions\Action;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResCompany;
use Awcodes\TableRepeater\Header;
use Closure;
use Carbon\Carbon;
use App\Filament\Forms;
use Filament\Notifications\Notification;
use App\Filament\Tables;
use Icetalker\FilamentTableRepeater\Forms\Components\TableRepeater;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Filament\Forms\Components\Wizard;

abstract class ImportExcelAction extends Action
{
    protected string|Closure|null $model;
    protected array $mappings = [];

    abstract protected function getModelClass(): string;

    abstract protected function getColumnMappings(): array;

    protected function setUp(): void
    {
        parent::setUp();

        $this->model = $this->getModelClass();
        $this->mappings = $this->getColumnMappings();

        $this->steps([
//        $this->form([
//            Wizard::make([
                Wizard\Step::make('Upload File')
                    ->schema([
                        Forms\Components\FileUpload::make('file')
                            ->disk(env('FILAMENT_FILESYSTEM_DISK', 's3'))
                            ->directory('imports')
                            ->label('Upload Excel/CSV')
                            ->acceptedFileTypes([
                                'text/csv',
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                            ])
                            ->getUploadedFileNameForStorageUsing(fn($file) => Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                                . '_' . time()
                                . '.' . $file->getClientOriginalExtension())
                            ->reactive()
                            ->required()
                            ->afterStateUpdated(function ($state, $set, $get) {
                                $fieldValue = $get('file');
                                $rows = $this->getRowsUploaded($fieldValue);
//                                Notification::make('test')->title(json_encode($state))->success()->send();
                            })
                    ]),

                Wizard\Step::make('Map Columns & Preview Data')
                    ->schema(function ($get) {
                        return [Tabs::make('Map Columns')
                            ->tabs([
                                Tabs\Tab::make('Map Columns')
                                    ->schema($get('file') ? $this->buildMappingSchema($get) : []),
                                Tabs\Tab::make('Preview Data')
                                    ->schema($get('file') ? $this->buildPreviewSchema($get) : [])
                            ])];
                    }),
//            ])
        ])
            ->modalWidth('7xl')
            ->action(function ($data) {
                $this->handleImport($data);
            });
    }

    protected function buildMappingSchema($get): array
    {
//        dd($get('file'));
        $fileValue = $get('file'); // Simpan ke variabel terlebih dahulu
//        dd(reset($fileValue));
        // Handle single file upload (jika menggunakan array)
        $rows = $this->getRowsUploaded($fileValue);

        $headers = array_shift($rows);
        $schema = [];

        foreach ($this->mappings as $column => $config) {
            $fieldset = Forms\Components\Fieldset::make($config['label'] ?? Str::headline($column))
                ->schema($this->getFieldComponents($column, $config, $headers));

            $schema[] = $fieldset;
        }

        return $schema;
    }

    protected function getFieldComponents(string $column, array $config, array $headers): array
    {
        $components = [
            Forms\Components\Select::make("mappings.{$column}")
                ->live()
                ->label($config['label'] ?? Str::headline($column))
                ->options(array_combine($headers, $headers))
                ->required($config['is_required'] ?? false)
                ->afterStateUpdated(function ($state, $set, $get) use ($config, $column, $headers) {
                    if ($config['type'] === 'select') {
                        $index = array_search($state, $headers);
                        $fieldValue = $get('file');
                        $rawRows = $this->getRowsUploaded($fieldValue);
                        $rows = array_slice($rawRows, 1);            // sisanya = data
                        $headersFilter = array_map('strval', $rawRows[0]);
                        $mappedRows = array_map(function ($row) use ($headersFilter) {
                            return array_combine($headersFilter, $row);
                        }, $rows);
//                        dd($headers[$index]);
                        $grouped = collect($mappedRows)->groupBy($headers[$index])->toArray();
                        $grouped = array_keys($grouped);
                        $grouped = array_map(function ($header) {
                            return ['csv_value' => $header];
                        }, $grouped);
                        $vals = [];
//                        dd($vals, $grouped);
                        $combined = array_map(function ($a, $b) {
                            if($b == null) {
                                return $a;
                            }
                            if($a == null) {
                                return [];
                            }
                            return array_merge($a, $b);
                        }, $grouped, $vals);
//                        dd($combined);
                        $set('mappings.' . $column . '_map', $combined);
//                        dd($grouped);
//                        Notification::make('test')->title(json_encode($state).$config['type'])->success()->send();
                    } else {
//                        Notification::make('test22222')->title($config['type'])->success()->send();

                    }

                })
        ];

        switch ($config['type']) {
            case 'select':
                $options = is_string($config['options']) && class_exists($config['options'])
                    ? $config['options']::pluck('name', 'id')->toArray()
                    : $config['options'];
//                dd(array_map(function($header) {
//                    return ['csv_value' => $header];
//                }, $headers));
                $components[] =
//                    Forms\Components\Repeater::make("mappings.{$column}_map")
//                    TableRepeater::make("mappings.{$column}_map")
                    \Awcodes\TableRepeater\Components\TableRepeater::make("mappings.{$column}_map")
                        ->headers([
                            Header::make('Excel Data'),
                            Header::make('DB Data')
                        ])
                    ->live()
                    ->schema([
//                        Forms\Components\Hidden::make('csv_value'),
                        Forms\Components\TextInput::make('csv_value')->readOnly(),
                        Forms\Components\Select::make('db_value')
                            ->label(function ($get) {
                                return $get('csv_value'); // ambil state dari field csv_value
                            })
                            ->options($options)
                            ->required()
                    ])
//                    ->afterStateHydrated(function (Forms\Components\Repeater $component, $state) {
//
////                        Notification::make('test')->title(json_encode($state)."HALLLO")->success()->send();
//
//                    })->afterStateUpdated(function (Forms\Components\Repeater $component, $state) {
////                        Notification::make('test')->title(json_encode($state))->success()->send();
//                    })
                    ->addable(false)
                    ->deletable(false);
                break;

            case 'enum':
                $components[] = Forms\Components\Select::make("mappings.{$column}_default")
                    ->label('Default Value')
                    ->live()
                    ->options($config['options'])
                    ->required($config['is_required'] ?? false);
                break;

            case 'boolean':
                $components[] = Forms\Components\Toggle::make("mappings.{$column}_default")
                    ->live()
                    ->label('Default Value');
                break;

            case 'date':
                $components[] = Forms\Components\DatePicker::make("mappings.{$column}_default")
                    ->label('Default Value')
                    ->live()
                    ->default($config['default'] ?? null)
                    ->displayFormat($config['type'] === 'datetime' ? 'Y-m-d H:i' : 'Y-m-d');
                break;
            case 'datetime':
                $components[] = Forms\Components\DateTimePicker::make("mappings.{$column}_default")
                    ->label('Default Value')
                    ->live()
                    ->default($config['default'] ?? null)
                    ->displayFormat($config['type'] === 'datetime' ? 'Y-m-d H:i' : 'Y-m-d');
                break;

            case 'number':
                $components[] = Forms\Components\TextInput::make("mappings.{$column}_default")
                    ->label('Default Value')
                    ->numeric()
                    ->live()
                    ->default($config['default'] ?? null);
                break;
        }

        return $components;
    }

    protected function buildPreviewSchema($get): array
    {
        $mappings = $get('mappings');
        $fileValue = $get('file'); // Simpan ke variabel terlebih dahulu

        $fileData = $this->getRowsUploaded($fileValue);

        $headers = array_shift($fileData);
        $rows = array_slice($fileData, 0, 10);

        // Format data untuk Tabulator
        $columns = array_map(fn($header) => [
            'title' => Str::headline($header),
            'field' => Str::slug($header, '_'),
            'sorter' => "string"
        ], $headers);

        $rows = array_map(fn($row) => [
            'id' => uniqid(),
            ...array_combine(
                array_column($columns, 'field'),
                $row
            )
        ], $rows);

//        dd($rows, $columns);
//        dd($rows);

        return [
            \Filament\Forms\Components\View::make('filament.forms.components.import-preview.import-preview-table')
                ->viewData([
                    'columns' => $columns,
                    'rows' => $rows
                ]),
        ];
    }

    protected function getPreviewHeaders(array $headers): array
    {
        return array_map(function ($header) {
            // Bersihkan header: trim spasi, ubah ke format judul
            return Str::headline(trim($header));
        }, $headers);
    }

    protected function handleImport($data): void
    {
        $disk = Storage::disk(env('FILAMENT_FILESYSTEM_DISK', 's3'));

        if (env('FILAMENT_FILESYSTEM_DISK', 's3') === 'local') {
            $filePath = $disk->path($data['file']);
        } else {
            // misalnya s3
            $filePath = tempnam(sys_get_temp_dir(), 'import_');
            file_put_contents($filePath, $disk->get($data['file']));
        }
        $mappings = $data['mappings'];
        $rows = $this->getRowsUploaded($data['file']);
        $headers = array_shift($rows);

//        dd($mappings, $rows, $headers);
        $company = TenancyHelper::getCurrentCompany();
        foreach ($rows as $idx =>$row) {
            $modelData = [];
            $errors = [];

            foreach ($this->mappings as $column => $settings) {
                try {
//                    dd($mappings[$column], $row, $row[$mappings[$column]]);
                    $state = $mappings[$column];
                    $index = array_search($state, $headers);
                    $dataRow = $this->mapValue($mappings,
                        $column,
                        $row[$index] ?? null,
                        $settings
                    );
//                    dd($dataRow);
                    if ($this->mappings[$column]['type'] === 'select') {
                        $modelData[$column . "_id"] = $dataRow;
                        $selectData = $this->mappings[$column]['options']::find($dataRow);
                        if ($selectData) {
                            $modelData[$column . "_row"] = $selectData->toArrayJson();
                        } else {
                            $modelData[$column . "_row"] = null;
                        }

                    } else {
                        $modelData[$column] = $dataRow;
                    }
                } catch (\Throwable $e) {
                    $errors[] = $e->getMessage();
                    $modelData[$column] = null;
                }
            }
//            dd($idx, $errors, $modelData);
            $modelData['company_id'] = $company->id;
            $modelData['company_row'] = $company->toArrayJson();
            $this->model::create($modelData);
        }
//
//        Excel::import(new class($mappings, $this->mappings, $this->model) implements ToCollection {
//            public function __construct(
//                public array  $mappings,
//                public array  $config,
//                public string $model
//            )
//            {
//            }
//
//            public function collection(Collection $rows)
//            {
//                foreach ($rows as $row) {
//                    $modelData = [];
//
//                    foreach ($this->config as $column => $settings) {
//                        try {
//                            $dataRow = $this->mapValue(
//                                $column,
//                                $row[$this->mappings[$column]] ?? null,
//                                $settings
//                            );
//                            if ($this->config[$column]['type'] === 'select') {
//                                $modelData[$column . "_id"] = $dataRow;
//                                $selectData = $this->config[$column]['options']::find($dataRow);
//                                if ($selectData) {
//                                    $modelData[$column . "_row"] = $selectData->toArrayJson();
//                                } else {
//                                    $modelData[$column . "_row"] = null;
//                                }
//
//                            } else {
//                                $modelData[$column] = $dataRow;
//                            }
//                        } catch (\Throwable $e) {
//                            $modelData[$column] = null;
//                        }
//                    }
//
//                    $this->model::create($modelData);
//                }
//            }
//
//            protected function mapValue(string $column, $value, array $settings)
//            {
//                return match ($settings['type']) {
//                    'select' => $this->handleSelectMapping($column, $value),
//                    'enum' => $this->handleEnumMapping($column, $value),
//                    'boolean' => (bool)$value,
//                    'date', 'datetime' => Carbon::parse($value),
//                    'number' => (float)$value,
//                    default => $value
//                };
//            }
//
//            protected function handleSelectMapping(string $column, $value)
//            {
//                $mapping = collect($this->mappings["{$column}_map"])
//                    ->firstWhere('csv_value', $value);
//
//                return $mapping['db_value'] ?? null;
//            }
//
//            protected function handleEnumMapping(string $column, $value)
//            {
//                return $this->mappings["{$column}_default"] ?? $value;
//            }
//        }, $filePath);
    }

    protected $rows;

    public function getRowsUploaded($fileValue)
    {
        if (isset($this->rows)) {
            return $this->rows;
        }
        $is_string = !is_array($fileValue);
        $fileValue = is_array($fileValue) ?
            reset($fileValue) : // Ambil filename dari array pertama
            $fileValue; // Jika langsung string
        $prefixFile = "livewire-tmp/";
        $pathName = $is_string ? $fileValue : $fileValue->getPathname();
        $pathName = str_replace("\\", "/", $pathName);
        $filename = $is_string ? $fileValue : $fileValue->getFilename();
        $filename = str_replace("\\", "/", $filename);
        $disk = env('LIVEWIRE_TEMPORARY_FILESYSTEM', 's3');

        $filePath = "";
        if ($disk == 's3') {
            $filePath = Storage::disk(env('LIVEWIRE_TEMPORARY_FILESYSTEM', 's3'))->path($prefixFile . $filename);
        } else {
            $filePath = $prefixFile . $filename;
        }
        $filePath = str_replace("\\", "/", $filePath);
        // Tentukan reader type secara manual
//        dd($filename, $filePath, file_exists($filePath), $disk);
        $mimeType = mime_content_type($pathName);
        $readerType = match ($mimeType) {
            'text/csv', 'text/plain' => \Maatwebsite\Excel\Excel::CSV,
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => \Maatwebsite\Excel\Excel::XLSX,
            default => \Maatwebsite\Excel\Excel::XLSX,
        };
        $this->rows = Excel::toArray(new class implements ToCollection {
            public function collection(Collection $collection)
            {
                return $collection;
            }
        }, $filePath, env('LIVEWIRE_TEMPORARY_FILESYSTEM', 's3'), $readerType)[0];
        return $this->rows;
    }

    protected function mapValue($mappings, string $column, $value, array $settings)
    {
        return match ($settings['type']) {
            'select' => $this->handleSelectMapping($mappings,$column, $value),
            'enum' => $this->handleEnumMapping($mappings, $column, $value),
            'boolean' => (bool)$value,
            'date', 'datetime' => Carbon::parse($value),
            'number' => (float)$value,
            default => $value
        };
    }

    protected function handleSelectMapping($mappings, string $column, $value)
    {
        $mappingRow = collect($mappings["{$column}_map"])
            ->firstWhere('csv_value', $value);

        return $mappingRow['db_value'] ?? null;
    }

    protected function handleEnumMapping($mappings, string $column, $value)
    {
        return $mappings["{$column}_default"] ?? $value;
    }
}
