<?php

namespace Modules\Recruitment\Filament\Resources;

use App\Enums\ApplicantStatusEnum;
use App\Filament\Forms\Components\FileUpload;
use App\Filament\Forms\Components\Hidden;
use App\Helpers\FilamentComponentHelper;
use App\Helpers\StringHelper;
use App\Helpers\TenancyHelper;
use App\Models\Applicant;
use App\Models\JobCategory;
use App\Models\Resources\ResCompany;
use App\Models\Resources\ResDocumentType;
use App\Models\Stage;
use App\Traits\Resources\GeneratesCleanModelLabel;
use Awcodes\TableRepeater\Components\TableRepeater;
use Awcodes\TableRepeater\Header;
use Carbon\Carbon;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Enums\FiltersLayout;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Modules\HumanResource\Models\HrDegree;
use Modules\HumanResource\Models\HrMaritalStatus;
use Modules\HumanResource\Models\HrSkill;
use Modules\HumanResource\Models\HrSkillLevel;
use Modules\HumanResource\Models\HrSkillType;
use Modules\Recruitment\Filament\Resources\RecApplicationResource\Pages;
use Modules\Recruitment\Filament\Resources\RecApplicationResource\RelationManagers;
use Modules\Recruitment\Models\RecApplication;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\Recruitment\Models\RecJobOpening;
use Modules\Recruitment\Models\RecRequirement;
use Modules\Recruitment\Models\RecStage;
use Modules\Recruitment\Models\RecStageStatus;

class RecApplicationResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = RecApplication::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Job Applications';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('job_opening_row.title')
                    ->label('Job'),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Contact')
                    ->formatStateUsing(function ($record) {
                        $phone = $record->phone ?? '';
                        $email = $record->email ?? '';
                        return new HtmlString("
                        <table>
                            <tr><td><strong>Phone:</strong></td><td>{$phone}</td></tr>
                            <tr><td><strong>Email:</strong></td><td>{$email}</td></tr>
                        </table>
                    ");
                    })
                    ->html()
                ,
                Tables\Columns\TextColumn::make('stage_id')
                    ->label('Status & Stage')
                    ->formatStateUsing(function ($record) {
                        $stage = $record->stage_row['name'] ?? '';
                        $status = $record->stage_status_row['name'] ?? '';
                        $reason = $record->reason ?? '';
//                        dd($stage, $status);
                        return new HtmlString("
                        <table>
                            <tr><td><strong>Stage:</strong></td><td>{$stage}</td></tr>
                            <tr><td><strong>Status:</strong></td><td>{$status}</td></tr>
                            <tr><td><strong>Reason:</strong></td><td>{$reason}</td></tr>
                        </table>
                    ");
                    })
                    ->html()
                ,
                Tables\Columns\TextColumn::make('last_processed_by')
                    ->label('Last Process')
                    ->formatStateUsing(function ($record) {
                        $last_processed_by = $record->last_processed_by ?? '';
                        $last_processed_at = $record->last_processed_at ?? '';
                        return new HtmlString("
                        <table>
                            <tr><td><strong>By:</strong></td><td>{$last_processed_by}</td></tr>
                            <tr><td><strong>At:</strong></td><td>{$last_processed_at}</td></tr>
                        </table>
                    ");
                    })
                    ->html()
                ,
//                Tables\Columns\TextColumn::make('status_row.name'),
//                Tables\Columns\TextColumn::make('status_stage_row.name'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
                Tables\Filters\Filter::make('stage')
                    ->form([
                        Forms\Components\Select::make('stage_filter')
                            ->required()
                            ->options(function ($record): Arrayable {
                                $array = RecStage::query()->orderBy('sequence', 'ASC')->pluck('name', 'id')
                                    //prepend
//                                    ->prepend('== Belum Memiliki Stage ==', '_NULL_')
                                ;
                                return $array;
                            }),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['stage_filter'],
                                function (Builder $query, $data): Builder {
//                                    if ($data === '_NULL_') return $query->whereNull('stage_id');
//                                    else return $query->where('stage_id', '=', $data);
                                    return $query->where('stage_id', '=', $data);
                                },
                            );
                    }),

                Tables\Filters\Filter::make('status')
                    ->form([
                        Forms\Components\Select::make('status_filter')
                            ->required()
                            ->options(function ($record): Arrayable {
                                $array = RecStageStatus::query()->orderBy('sequence', 'ASC')->pluck('name', 'id');
                                return $array;
                            }),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['status_filter'],
                                function (Builder $query, $data): Builder {
                                    return $query->where('stage_status_id', '=', $data);
                                },
                            );
                    }),
                Tables\Filters\Filter::make('job_opening')
                    ->form([
                        Forms\Components\Select::make('job_opening_filter')
                            ->required()
                            ->options(function ($record): Arrayable {
                                $array = RecJobOpening::query()->orderBy('created_at', 'ASC')->pluck('title', 'id')
                                    //prepend
                                    //                                    ->prepend('== Belum Memiliki Stage ==', '_NULL_')
                                ;
                                return $array;
                            }),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['job_opening_filter'],
                                function (Builder $query, $data): Builder {
                                    return $query->where('job_opening_id', '=', $data);
                                },
                            );
                    }),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\Select::make('time_filter')
                            ->options([
                                'all' => 'Seluruhnya',
                                '1_year' => '1 Tahun Terakhir',
                                '6_months' => '6 Bulan Terakhir',
                                '3_months' => '3 Bulan Terakhir',
                                '1_month' => '1 Bulan Terakhir',
                                '1_week' => '1 Minggu Terakhir',
                                '1_day' => '1 Hari Terakhir',
                            ])
                            ->required()
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        if ($data['time_filter'] === '1_year') {
                            return $query->where('created_at', '>=', Carbon::now()->subYears(1));
                        } elseif ($data['time_filter'] === '6_months') {
                            return $query->where('created_at', '>=', Carbon::now()->subMonths(6));
                        } elseif ($data['time_filter'] === '3_months') {
                            return $query->where('created_at', '>=', Carbon::now()->subMonths(3));
                        } elseif ($data['time_filter'] === '1_month') {
                            return $query->where('created_at', '>=', Carbon::now()->subMonth());
                        } elseif ($data['time_filter'] === '1_week') {
                            return $query->where('created_at', '>=', Carbon::now()->subWeek());
                        } elseif ($data['time_filter'] === '1_day') {
                            return $query->where('created_at', '>=', Carbon::now()->subDay());
                        } else {
                            return $query;
                        }
                    }),
            ], layout: FiltersLayout::AboveContent)
            //button Apply Filter
//            ->deferFilters()
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
            RelationManagers\HistoryRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecApplications::route('/'),
            'create' => Pages\CreateRecApplication::route('/create'),
            'edit' => Pages\EditRecApplication::route('/{record}/edit'),
        ];
    }

    public static function getRequirementsCheckboxlistFormSchema($requirement_rows, $other_requirements): array
    {
        $formFieldList = [];
        $idx = 0;
        foreach ($requirement_rows as $requirement) {
            if (empty($requirement['id'])) continue;
            $options = [];
            $options[$requirement['id']] = $requirement['description'];
            $formFieldList[] = Forms\Components\CheckboxList::make("requirement_ids_" . $idx . "_" . $requirement['id'])
                ->hiddenLabel(true)
                ->options($options)
                ->validationMessages(['required' => 'Wajib di isi', 'array' => 'Wajib disimpan sebagai array', 'min' => 'Wajib memenuhi semua syarat'])
                ->rules($requirement['is_required'] ? ['required', 'array', 'min:1'] : ['nullable']);
            $idx++;
        }
        foreach ($other_requirements as $requirement) {
            if (empty($requirement['description'])) continue;
            $options = [];
            $options[Str::slug($requirement['description'])] = $requirement['description'];
            $formFieldList[] =
//                Forms\Components\CheckboxList::make("answer_requirements." . $idx)
                Forms\Components\CheckboxList::make("requirement_ids_" . $idx . "_" . Str::slug($requirement['description']))
                    ->hiddenLabel(true)
                    ->options($options)
                    ->validationMessages(['required' => 'Wajib di isi', 'array' => 'Wajib disimpan sebagai array', 'min' => 'Wajib memenuhi semua syarat'])//                ->rules($requirement['is_required'] ? ['required', 'array', 'min:1'] : ['nullable']);
                    ->rules($requirement['is_required'] ? ['required', 'array', 'min:1'] : ['nullable']);
            $idx++;
        }

        return [Forms\Components\Group::make($formFieldList)];
    }

    public static function getRequirementsCheckboxlistFormSchema2($requirement_rows, $other_requirements): array
    {
        $options = [];
        $map_options = [];
        $total_required = 0;
        foreach ($requirement_rows as $requirement) {
            if (empty($requirement['id'])) continue;
            $options[$requirement['id']] = $requirement['description'];
            $total_required = $total_required + ($requirement['is_required'] ? 1 : 0);
            $map_options[$requirement['id']] = ["type" => "main", "description" => $requirement['description']];
        }
        foreach ($other_requirements as $requirement) {
            if (empty($requirement['description'])) continue;
            $options[Str::slug($requirement['description'])] = $requirement['description'];
            $total_required = $total_required + ($requirement['is_required'] ? 1 : 0);
            $map_options[Str::slug($requirement['description'])] = ["type" => "other", "description" => $requirement['description']];
        }
        $isRequired = $total_required > 0;
        $rules = ['array'];
        if ($isRequired) $rules = array_merge($rules, ['required', 'min:' . $total_required]);
//        dd($options, $map_options, $isRequired);
        return [
//            Forms\Components\Toggle::make('has_requirements')->hidden(true)->default((count($requirement_rows) + count($other_requirements)) > 0),
            Forms\Components\CheckboxList::make('requirement_ids')
                ->label('Persyaratan')
                ->options($options)
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set) use ($map_options) {
//                $requirements = RecRequirement::whereIn('id', $state)->get();
//                if ($requirements) {
//                    $set('answer_requirements', $requirements->map(function ($requirement) {
//                        $requirementRow = $requirement;
//                        $requirementRow['answer'] = true;
//                        return $requirementRow;
//                    }));
//                } else {
//                    $set('answer_requirements', []);
//                }
//                dd($state);
                    $selectedItems = array_map(function ($id) use ($map_options) {
                        if (isset($map_options[$id])) {
                            if ($map_options[$id]['type'] == 'other') {
                                return array_merge($map_options[$id], ['id' => "", 'answer' => true]);
                            } else {
                                return array_merge($map_options[$id], ['id' => $id, 'answer' => true]);
                            }
                        }
                        return [];
                    }, $state);

                    $selectedItems = array_filter($selectedItems);
                    $set('answer_requirements', $selectedItems);
                })
//                ->rules(['required', 'array', 'min:' . (count($requirement_rows) + count($other_requirements))])
                ->rules($rules)
                ->required($isRequired)
                ->validationMessages(['required' => 'Wajib di isi', 'array' => 'Wajib disimpan sebagai array', 'min' => 'Wajib memenuhi semua syarat'])
        ];
    }

    public static function getPersonalInfoFormSchema($isRequired = false)
    {

        return [
            Forms\Components\Fieldset::make('Data Diri')->schema([
                Forms\Components\TextInput::make('name')->label('Nama')->maxLength(255)
                    ->required($isRequired),
                Forms\Components\Select::make('gender')
                    ->label('Jenis Kelamin')
                    ->options([
                        'male' => 'Pria',
                        'female' => 'Wanita',
                    ])->default('male')
                    ->required($isRequired),
                Forms\Components\TextInput::make('phone')->label('Nomoh HP')->tel()
                    ->maxLength(255)
                    ->required($isRequired),
                Forms\Components\TextInput::make('email')->label('Email')->email()
                    ->maxLength(255)->required($isRequired),
                Forms\Components\TextInput::make('age')->label('Usia')->numeric()
                    ->minValue(15)->default(15)->required($isRequired),
                Forms\Components\DatePicker::make('birth_date')->label('Tanggal Lahir')
                    ->required($isRequired),
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'marital_status',
                    label: 'Status Pernikahan', model: TenancyHelper::addWhereCurrentCompany(HrMaritalStatus::class),
                    model_label: 'code', model_label_formula: "{{code}} ({{name}})"),
                Forms\Components\Select::make('total_children')
                    ->label('Jumlah Anak/Tanggungan')->required($isRequired)->default(0)
                    ->options([
                        0 => '0',
                        1 => '1',
                        2 => '2',
                        3 => '3',
                        4 => '>3',
                    ])
                    ->selectablePlaceholder(false),
                Forms\Components\TextInput::make('identity_no')->label('Nomor KTP')
                    ->minLength(16)->maxLength(16)
                    ->default(null)->required($isRequired),
            ])->columns(3),
            Forms\Components\Fieldset::make('Kontak Darurat')->schema([
                Forms\Components\TextInput::make('emergency_name')
                    ->label('Nama')->required($isRequired),
                Forms\Components\TextInput::make('emergency_phone')
                    ->label('No HP')->required($isRequired),
                Forms\Components\Select::make('emergency_relation')
                    ->label('Hubungan')->required($isRequired)
                    ->options([
                        'parent' => 'Orang Tua',
                        'spouse' => 'Pasangan',
                        'sibling_older' => 'Kakak',
                        'sibling_younger' => 'Adik',
                        'uncle' => 'Paman',
                        'aunt' => 'Bibi',
                        'cousin' => 'Sepupu',
                    ])->default('spouse'),
            ])->columns(3),
            ...FilamentComponentHelper::generateAdministrativeAddress(
                isRequired: $isRequired, prefix: "current",
                label: "Alamat saat ini", lang: "id",
                isAllCountry: false,
            ),
            ...FilamentComponentHelper::generateAdministrativeAddress(
                isRequired: $isRequired,
                prefix: "permanent",
                label: "Alamat sesuai KTP", lang: "id",
                isAllCountry: false,
            ),
        ];
    }

    public static function getEducationAndSkillsFormSchema($isRequired = false)
    {

        return [
            Forms\Components\Grid::make('resumes')->schema([
                TableRepeater::make('skills')->label('Ketrampilan/Skill *')
                    ->headers([
                        Header::make('skill_type')->label('Jenis Skill')->width('150px'),
                        Header::make('skill')->label('Skill')->width('150px'),
                        Header::make('skill_level')->label('Skill Level')->width('150px'),
                    ])
                    ->schema([
//                    Forms\Components\TextInput::make('title')
//                        ->label('Ketrampilan')
//                        ->placeholder('Isi keterampilan yang anda miliki')
//                        ->required(),
                        Forms\Components\Select::make('skill_type_id')
                            ->label('Skill Type')
                            ->options(TenancyHelper::addWhereCurrentCompany(HrSkillType::class)->pluck('name', 'id'))
                            ->searchable()
                            ->required($isRequired)
                            ->reactive() // Menandakan bahwa field ini reaktif
                            ->afterStateUpdated(function ($set, $state) {
                                // Mengatur field skill dan skill level berdasarkan skill_type_id
                                $set('skill_id', null); // Reset skill
                                $set('skill_level_id', null); // Reset skill level
                            }),

                        Forms\Components\Select::make('skill_id')
                            ->label('Skill')
                            ->options(function ($get) {
                                $skill_type_id = $get('skill_type_id');
                                return HrSkill::where('skill_type_id', $skill_type_id)->pluck('name', 'id');
                            })
                            ->required($isRequired)
                            ->searchable()
                            ->reactive(), // Menandakan bahwa field ini reaktif dan bergantung pada skill_type_id

                        Forms\Components\Select::make('skill_level_id')
                            ->label('Skill Level')
                            ->options(function ($get) {
                                $skill_type_id = $get('skill_type_id');
                                return HrSkillLevel::where('skill_type_id', $skill_type_id)->pluck('name', 'id');
                            })
                            ->required($isRequired)
                            ->searchable()
                            ->reactive(), //
                    ])
                    ->rules($isRequired ? ['required', 'array', 'min:1'] : [])
                    ->validationMessages(['required' => 'Form ini harus diisi.', 'min' => 'Form Wajib diisi'])
                    ->default([
                        ['skill_type_id' => null]
                    ],),
                TableRepeater::make('educations')->label('Pendidikan *')
                    ->headers([
                        Header::make('type')->label('Jenjang Pendidikan')->width('150px'),
                        Header::make('name')->label('Nama Sekolah/Universitas')->width('150px'),
                        Header::make('start_year')->label('Tahun Masuk')->width('150px'),
                        Header::make('end_year')->label('Tahun Keluar')->width('150px'),
                        Header::make('gpa_value')->label('Nilai NEM (SD,SMP,SMA) / IPK (D1,D3,S1,S2,S3)')->width('150px'),
                    ])
                    ->schema([
                        Forms\Components\Select::make('type')
                            ->label('Jenjang Pendidikan')
                            ->options(TenancyHelper::addWhereCurrentCompany(HrDegree::class)->pluck('name', 'name'))
                            ->required($isRequired),
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Sekolah/Universitas')
                            ->maxLength(255)
                            ->required($isRequired),
                        Forms\Components\TextInput::make('start_year')
                            ->label('Tahun Masuk')
                            ->required($isRequired)
                            ->numeric()
                            ->minValue(1970)
                            ->maxValue(intval(date('Y')))
                            ->default(2000),
                        Forms\Components\TextInput::make('end_year')
                            ->label('Tahun Keluar')
                            ->required($isRequired)
                            ->numeric()
                            ->minValue(1975)
                            ->maxValue(intval(date('Y')))
                            ->default(2005),
                        Forms\Components\TextInput::make('gpa_value')
                            ->label('Nilai NEM (SD,SMP,SMA) / IPK (D1,D3,S1,S2,S3)')
                            ->required($isRequired)
                            ->numeric()
                            ->default(3),
                    ])
                    ->rules(['required', 'array', 'min:1'])
                    ->validationMessages(['required' => 'Form ini harus diisi.', 'min' => 'Form Wajib diisi'])
                    ->default([
                        ['type' => '', 'name' => '', 'start_year' => intval(date('Y')),
                            'end_year' => intval(date('Y')), 'gpa_value' => 3]
                    ],),
                TableRepeater::make('trainings')->label('Training/Sertifikasi (Jika Memiliki)')
                    ->headers([
                        Header::make('title')->label('Nama Training')->width('150px'),
                        Header::make('year')->label('Tahun Training')->width('150px'),
                        Header::make('organizer')->label('Penyelenggara Training')->width('150px'),
                    ])
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Nama Training')
                            ->placeholder('Isi keterampilan yang anda miliki')
//                            ->required($isRequired)
                        ,
                        Forms\Components\TextInput::make('year')
                            ->label('Tahun Training')
//                            ->required($isRequired)
                            ->numeric()
                            ->minValue(1970)
                            ->maxValue(intval(date('Y')))
                            ->default(2000),
                        Forms\Components\TextInput::make('organizer')
                            ->label('Penyelenggara Training')
                            ->placeholder('Isi nama penyelenggara Training/Sertifikasi')
//                            ->required($isRequired)
                        ,
                    ])
//                    ->rules(['required', 'array', 'min:1'])
//                    ->validationMessages(['required' => 'Form ini harus diisi.', 'min' => 'Form Wajib diisi'])
                    ->default([
                        ['title' => '-', 'organizer' => '-', 'year' => intval(date('Y')),]
                    ],),
            ])->statePath('resumes'),
        ];
    }

    public static function getRepeaterDocumentsFormSchema($documents = [], $isRequired = false): array
    {
        return [
            Forms\Components\Repeater::make('documents')
                ->relationship('documents')
                ->label('Documents/Certificates')
                ->schema([
                    Forms\Components\TextInput::make("name")
                        ->default("Sertifikat"),
                    Forms\Components\Select::make("type")
                        ->options(ResDocumentType::query()->selectRaw("code, name")->pluck('name', 'code'))
//                        ->required()
                        ->searchable(),
                    Hidden::make("file_type"),
                    Hidden::make("mime_type"),
                    Hidden::make("file_size"),
                    FilamentComponentHelper::generateFileUploadImageAndPdf([
                        'id' => 'file_url',
                        'label' => 'Document',
                        'placeholder' => '',
                        'prefix' => 'certificate',
                        'folder' => 'document/certificate',
                        'required' => false,
                        'min_size' => 0,
                        'max_size' => 1024 * 5, // 10Mb
                    ])->afterStateUpdated(function ($state, $get, $set) {
                        // After file is uploaded, populate the hidden fields

                        $file = $state;//$get("{$targetArray}.".$id);

                        if ($file) {
                            // Extract the file details
                            $fileType = $file->getClientOriginalExtension();  // Get file extension
                            $mimeType = $file->getMimeType();  // Get mime type
                            $fileSize = $file->getSize();  // Get file size in bytes

                            $set("file_type", $fileType);  // Set file type from extension
                            $set("mime_type", $mimeType);  // Set mime type
                            $set("file_size", $fileSize);  // Set file size (in bytes)
                        }
                    }),
                    Hidden::make("module_name")->default('Recruitment'),
                    Hidden::make("table_name")->default('rec_applications'),
                    Hidden::make("source_name")->default('application'),
                ])
                ->columns(3)
                ->columnSpanFull()
                ->addActionAlignment(Alignment::Center)
//                ->default($documents)
                ->default([]),
        ];
    }

    public static function getDocumentsFormSchema($isRequired = false): array
    {
        return [
            ...FilamentComponentHelper::generateFileUploadPdfWithTargetArray([
                'id' => 'cv',
                'target_array' => 'documents.0',
                'label' => 'Curriculum Vitae',
                'placeholder' => '',
                'prefix' => 'cv',
                'folder' => 'document/cv',
//                'required' => true,
                'required' => $isRequired,
                'min_size' => 0,
                'max_size' => 1024 * 5, // 10Mb
            ]),


            ...FilamentComponentHelper::generateFileUploadImageAndPdfWithTargetArray([
                'id' => 'photo',
                'target_array' => 'documents.1',
                'label' => 'Pas Foto',
                'placeholder' => '',
                'prefix' => 'photo',
                'folder' => 'document/photo',
//                'required' => true,
                'required' => $isRequired,
                'min_size' => 0,
                'max_size' => 1024 * 5, // 10Mb
            ]),

            ...FilamentComponentHelper::generateFileUploadImageAndPdfWithTargetArray([
                'id' => 'identity_card',
                'target_array' => 'documents.2',
                'label' => 'KTP',
                'placeholder' => '',
                'prefix' => 'identity_card',
                'folder' => 'document/identity_card',
//                'required' => true,
                'required' => $isRequired,
                'min_size' => 0,
                'max_size' => 1024 * 5, // 10Mb
            ]),

            ...FilamentComponentHelper::generateFileUploadImageAndPdfWithTargetArray([
                'id' => 'family_card',
                'target_array' => 'documents.3',
                'label' => 'KK',
                'placeholder' => '',
                'prefix' => 'family_card',
                'folder' => 'document/family_card',
                //                'required' => true,
                'required' => $isRequired,
                'min_size' => 0,
                'max_size' => 1024 * 5, // 10Mb
            ]),

            ...FilamentComponentHelper::generateFileUploadImageAndPdfWithTargetArray([
                'id' => 'drive_license',
                'target_array' => 'documents.4',
                'label' => 'SIM (Untuk Operator)',
                'placeholder' => 'Upload SIM',
                'prefix' => 'drive_license',
                'folder' => 'document/drive_license',
                'required' => false,
                'min_size' => 0,
                'max_size' => 1024 * 5, // 10Mb
            ]),

            ...FilamentComponentHelper::generateFileUploadImageAndPdfWithTargetArray([
                'id' => 'operator_license_url',
                'target_array' => 'documents.5',
                'label' => 'SIO (Jika Memiliki) Untuk Operator',
                'placeholder' => 'Upload SIO',
                'prefix' => 'operator_license',
                'folder' => 'document/operator_license',
                'required' => false,
                'min_size' => 0,
                'max_size' => 1024 * 5, // 10Mb
            ]),

            ...FilamentComponentHelper::generateFileUploadImageAndPdfWithTargetArray([
                'id' => 'degree_certificate',
                'target_array' => 'documents.6',
                'label' => 'Ijazah Terakhir',
                'placeholder' => 'Upload Ijazah',
                'prefix' => 'degree_certificate',
                'folder' => 'document/degree_certificate',
                'required' => false,
                'min_size' => 0,
                'max_size' => 1024 * 5, // 10Mb
            ]),

            Forms\Components\TextInput::make('video_sim_sio_url')
                ->label('Video (Upload ke Youtube) keaslian doc. SIM/SIO/SIMPER (video bolak balik MENUNJUKAN hologram pada SIM)')
                ->placeholder('Masukkan link youtube video untuk menunjukkan keaslian doc. SIM/SIO/SIMPER')
                ->regex('/http(?:s?):\/\/(?:www\.)?youtu(?:be\.com\/watch\?v=|\.be\/)([\w\-\_]*)(&(amp;)?‌​[\w\?‌​=]*)?/')
                ->validationMessages(['regex' => 'Masukkan link youtube yang benar (Upload Video terlebih dahulu ke youtube)'])
                ->maxLength(255)
                ->default(null),
            Forms\Components\TextInput::make('video_operation_url')
                ->label('Video mengoprasikan unit (untuk posisi operator)')
                ->placeholder('Masukkan link youtube video mengoperasikan unit (untuk posisi operator)')
                ->regex('/http(?:s?):\/\/(?:www\.)?youtu(?:be\.com\/watch\?v=|\.be\/)([\w\-\_]*)(&(amp;)?‌​[\w\?‌​=]*)?/')
                ->validationMessages(['regex' => 'Masukkan link youtube yang benar (Upload Video terlebih dahulu ke youtube)'])
                ->maxLength(255)
                ->default(null),
            Forms\Components\Repeater::make('certifications')->label('Sertifikat Ketrampilan/Training')
                ->schema([
                    FilamentComponentHelper::generateFileUploadImageAndPdf([
                        'id' => 'file_url',
                        'label' => 'Sertifikat',
                        'placeholder' => '',
                        'prefix' => 'certificate',
                        'folder' => 'document/certificate',
                        'required' => false,
                        'min_size' => 0,
                        'max_size' => 1024 * 5, // 10Mb
                    ])->afterStateUpdated(function ($state, $get, $set) {
                        // After file is uploaded, populate the hidden fields

                        $file = $state;//$get("{$targetArray}.".$id);

                        if ($file) {
                            // Extract the file details
                            $fileType = $file->getClientOriginalExtension();  // Get file extension
                            $mimeType = $file->getMimeType();  // Get mime type
                            $fileSize = $file->getSize();  // Get file size in bytes

                            // Update the values of the hidden fields based on the uploaded file
////                    $get("{$targetArray}.file_url", $file->getFilename());
                            $set("name", "Sertifikat");  // Use the label as the name
                            $set("type", "certificate");  // Set file type to 'cv' or other
                            $set("file_type", $fileType);  // Set file type from extension
                            $set("mime_type", $mimeType);  // Set mime type
                            $set("file_size", $fileSize);  // Set file size (in bytes)
                        }
                    }),
                    Hidden::make("name")
                        ->default("Sertifikat"),
                    Hidden::make("type"),
                    Hidden::make("file_type"),
                    Hidden::make("mime_type"),
                    Hidden::make("file_size")
                ])
                ->default([
                    ['file_url' => null]
                ],)
//                ->afterStateUpdated(function ($state, callable $set, callable $get) {
//                    $documents = $get('documents') ?? [];
//
//                    // Hapus semua dokumen dengan type = 'sertifikat'
//                    $documents = array_filter($documents, fn ($doc) => $doc['type'] !== 'sertifikat');
//                    $certificate_documents = array_filter($documents, fn ($doc) => $doc['type'] === 'sertifikat');
//
//                    // Tambahkan ulang dari repeater
//                    $idx = 1;
//                    foreach ($state as $row) {
//                        if (!empty($row['file'])) {
//                            $documents[] = [
//                                'name' => 'Sertifikat '.$idx,
//                                'type' => 'sertifikat',
//                                'file_type' => 'image',
//                                'file_url' => $row['file'],
//                                'nama' => $row['nama'] ?? '',
//                            ];
//                        }
//                    }
//
//                    $set('documents', array_values($documents));
//                })
            ,
        ];
    }

    public static function getRepeaterHistoriesFormSchema($histories = [], $isRequired = false): array
    {
        return [
            Forms\Components\Repeater::make('histories')
                ->relationship('histories')
                ->label('Histories')
                ->schema([
                    Forms\Components\TextInput::make("name")
                        ->default("Sertifikat"),
                    Forms\Components\Select::make("type")
                        ->options(ResDocumentType::query()->selectRaw("code, name")->pluck('name', 'code'))
//                        ->required()
                        ->searchable(),
                    Hidden::make("file_type"),
                    Hidden::make("mime_type"),
                    Hidden::make("file_size"),
                    FilamentComponentHelper::generateFileUploadImageAndPdf([
                        'id' => 'file_url',
                        'label' => 'Document',
                        'placeholder' => '',
                        'prefix' => 'certificate',
                        'folder' => 'document/certificate',
                        'required' => false,
                        'min_size' => 0,
                        'max_size' => 1024 * 5, // 10Mb
                    ])->afterStateUpdated(function ($state, $get, $set) {
                        // After file is uploaded, populate the hidden fields

                        $file = $state;//$get("{$targetArray}.".$id);

                        if ($file) {
                            // Extract the file details
                            $fileType = $file->getClientOriginalExtension();  // Get file extension
                            $mimeType = $file->getMimeType();  // Get mime type
                            $fileSize = $file->getSize();  // Get file size in bytes

                            $set("file_type", $fileType);  // Set file type from extension
                            $set("mime_type", $mimeType);  // Set mime type
                            $set("file_size", $fileSize);  // Set file size (in bytes)
                        }
                    }),
                    Hidden::make("module_name")->default('Recruitment'),
                    Hidden::make("table_name")->default('rec_applications'),
                    Hidden::make("source_name")->default('application'),
                ])
                ->columns(3)
                ->columnSpanFull()
                ->addActionAlignment(Alignment::Center)
//                ->default($histories)
                ->default([]),
        ];
    }

}
