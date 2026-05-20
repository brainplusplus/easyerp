<?php

namespace Modules\HumanResource\Filament\Resources;

use App\Filament\Forms\Components\Hidden;
use App\Helpers\FilamentComponentHelper;
use App\Helpers\FileHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResAdministrativeDivision;
use App\Models\Resources\ResBank;
use App\Models\Resources\ResBranch;
use App\Models\Resources\ResCompany;
use App\Models\Resources\ResCountry;
use App\Models\Resources\ResCurrency;
use App\Models\Resources\ResDocumentType;
use App\Models\Resources\ResLanguage;
use App\Models\Resources\ResLocation;
use App\Models\Resources\ResTimezone;
use App\Models\Resources\ResUser;
use App\Traits\Resources\GeneratesCleanModelLabel;
use Awcodes\TableRepeater\Header;
use Filament\Notifications\Notification;
use Filament\Support\Enums\Alignment;
use Icetalker\FilamentTableRepeater\Forms\Components\TableRepeater;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;
use Modules\HumanResource\Filament\Resources\HrEmployeeResource\Actions\HrEmployeeImportExcelAction;
use Modules\HumanResource\Filament\Resources\HrEmployeeResource\Pages;
use Modules\HumanResource\Filament\Resources\HrEmployeeResource\RelationManagers;
use Modules\HumanResource\Models\HrDegree;
use Modules\HumanResource\Models\HrDepartment;
use Modules\HumanResource\Models\HrDepartureReason;
use Modules\HumanResource\Models\HrEmployee;
use App\Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use App\Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Modules\HumanResource\Models\HrEmployeeGrade;
use Modules\HumanResource\Models\HrEmploymentType;
use Modules\HumanResource\Models\HrInsuranceProvider;
use Modules\HumanResource\Models\HrJob;
use Modules\HumanResource\Models\HrMaritalStatus;
use Modules\HumanResource\Models\HrReligion;
use Modules\HumanResource\Models\HrSkill;
use Modules\HumanResource\Models\HrSkillLevel;
use Modules\HumanResource\Models\HrSkillType;
use Modules\HumanResource\Models\HrTag;

class HrEmployeeResource extends Resource
{
    use GeneratesCleanModelLabel;

    protected static ?string $model = HrEmployee::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?int $navigationSort = 3;
    protected static ?string $navigationLabel = 'Employees';

    protected static ?string $navigationGroup = 'Employees & Departments';


    public static function getFormMain()
    {
        return [
            Forms\Components\TextInput::make('name')->required(),
            FilamentComponentHelper::generateFileUploadImage([
                'id' => 'photo_url',
                'label' => 'Photo',
                'placeholder' => '',
                'prefix' => 'photo',
                'folder' => 'photo/hr/employee',
                'required' => false,
                'min_size' => 0,
                'max_size' => 1024 * 5, // 10Mb
            ]),
            Forms\Components\TextInput::make('code')->readOnly(),
            Forms\Components\TextInput::make('code_old'),
            Forms\Components\TextInput::make('pin_no'),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'user', label: 'User', model: TenancyHelper::addWhereCurrentCompany(ResUser::class), model_label: 'name'),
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


    public static function getEducationAndSkillsFormSchema($isRequired = false)
    {

        return [
            Forms\Components\Grid::make('resumes')->schema([
                \Awcodes\TableRepeater\Components\TableRepeater::make('skills')->label('Ketrampilan/Skill *')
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
                            ->options(HrSkillType::all()->pluck('name', 'id'))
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
                \Awcodes\TableRepeater\Components\TableRepeater::make('educations')->label('Pendidikan *')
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
                            ->options(HrDegree::all()->pluck('name', 'name'))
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
                \Awcodes\TableRepeater\Components\TableRepeater::make('trainings')->label('Training/Sertifikasi (Jika Memiliki)')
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

    public static function getFormWorkInfo()
    {
        return [
            Forms\Components\TextInput::make('work_email'),
            Forms\Components\TextInput::make('work_phone'),
            Forms\Components\TextInput::make('work_mobile'),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'company', label: 'Company', model: TenancyHelper::addWhereCurrentCompany(ResCompany::class, 'id'), model_label: 'name', is_required: true),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'branch', label: 'Site', model: TenancyHelper::addWhereCurrentCompany(ResBranch::class), model_label: 'name', is_required: true),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'location', label: 'Location', model: TenancyHelper::addWhereCurrentCompany(ResLocation::class), model_label: 'name'),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'department', label: 'Department', model: TenancyHelper::addWhereCurrentCompany(HrDepartment::class), model_label: 'name'),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'job', label: 'Job', model: TenancyHelper::addWhereCurrentCompany(HrJob::class), model_label: 'name'),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'manager', label: 'Manager', model: TenancyHelper::addWhereCurrentCompany(HrEmployee::class), model_label: 'name'),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'employment_type', label: 'Employment Type', model: TenancyHelper::addWhereCurrentCompany(HrEmploymentType::class), model_label: 'name'),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'grade', label: 'Grade', model: TenancyHelper::addWhereCurrentCompany(HrEmployeeGrade::class), model_label: 'name'),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'timezone', label: 'Timezone', model: ResTimezone::class, model_label: 'name'),
            Forms\Components\Select::make('gender')->options([
                'male' => 'Male',
                'female' => 'Female',
                'other' => 'Other',
            ])->default('male'),
            ...FilamentComponentHelper::generateSelectJsonArrayForms(field: 'tag', label: 'Tags', model: TenancyHelper::addWhereCurrentCompany(HrTag::class), model_label: 'name'),
        ];
    }

    public static function getFormContract()
    {
        return [
            Forms\Components\DatePicker::make('date_start_contract'),
            Forms\Components\Toggle::make('is_active')->default(true),
            Forms\Components\DatePicker::make('date_end_contract'),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'departure_reason', label: 'Departure Reason', model: TenancyHelper::addWhereCurrentCompany(HrDepartureReason::class), model_label: 'name'),
            Forms\Components\DatePicker::make('date_offer'),
            Forms\Components\DatePicker::make('date_retirement'),
            Forms\Components\TextInput::make('source_job_info'),
            Forms\Components\TextInput::make('rack'),
        ];
    }

    public static function getFormAddressAndContact()
    {
        return [
            Forms\Components\Fieldset::make('Private Contact')->schema([
                Forms\Components\TextInput::make('email'),
                Forms\Components\TextInput::make('phone'),
                Forms\Components\TextInput::make('mobile'),
            ]),
            ...FilamentComponentHelper::generateAdministrativeAddress(isRequired: false, prefix: "current"),
            ...FilamentComponentHelper::generateAdministrativeAddress(isRequired: false, prefix: "permanent"),
            Forms\Components\Fieldset::make('Emergency Contact')->schema([
                Forms\Components\TextInput::make('emergency_name'),
                Forms\Components\TextInput::make('emergency_phone'),
                Forms\Components\Select::make('emergency_relation')->options([
                    'parent' => 'Parent',
                    'spouse' => 'Spouse',
                    'sibling_older' => 'Sibling Older (Kakak)',
                    'sibling_younger' => 'Sibling Older (Adik)',
                    'uncle' => 'Uncle',
                    'aunt' => 'Aunt',
                    'cousin' => 'Cousin',
                ])->default('parent'),
            ]),
            Forms\Components\Fieldset::make('Families')->schema([
                TableRepeater::make('families')
                    ->schema([
                        Forms\Components\TextInput::make('name'),
                        Forms\Components\Select::make('relation')->options([
                            'parent' => 'Parent',
                            'spouse' => 'Spouse',
                            'children' => 'Children',
                        ])->default('parent'),
                        Forms\Components\Select::make('gender')->options([
                            'male' => 'Male',
                            'female' => 'Female',
                        ])->default('male'),
                    ])
                    ->reorderable()
                    ->cloneable()
                    ->collapsible()
                    ->maxItems(5)
                    ->columnSpan('full'),
            ])->columns(1)->columnSpanFull(),
        ];
    }

    public static function getFormPersonalInformation()
    {
        return [
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'nationality_country', label: 'Nationality Country', model: ResCountry::class, model_label: 'name'),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'language', label: 'Language', model: ResLanguage::class, model_label: 'name'),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'religion', label: 'Religion', model: TenancyHelper::addWhereCurrentCompany(HrReligion::class), model_label: 'name'),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'birth_country', label: 'Birth Country', model: ResCountry::class, model_label: 'name'),
            Forms\Components\TextInput::make('birth_place'),
            Forms\Components\DatePicker::make('birth_date'),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'marital_status', label: 'Marital Status', model: TenancyHelper::addWhereCurrentCompany(HrMaritalStatus::class), model_label: 'name'),
            Forms\Components\TextInput::make('marital_children_total')->numeric()->default(0),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'degree', label: 'Degree', model: TenancyHelper::addWhereCurrentCompany(HrDegree::class), model_label: 'name'),
            Forms\Components\TextInput::make('degree_field'),
            Forms\Components\TextInput::make('degree_school'),
            Forms\Components\Select::make('blood_group')->options([
                'A+' => 'A+',
                'A-' => 'A-',
                'B+' => 'B+',
                'B-' => 'B-',
                'AB+' => 'AB+',
                'AB-' => 'AB-',
                'O+' => 'O+',
                'O-' => 'O-',
            ])->default('A+'),
            Forms\Components\Textarea::make('family_background'),
            Forms\Components\Textarea::make('health_details'),
        ];
    }

    public static function getFormPersonalIdentity()
    {
        return [
            Forms\Components\Fieldset::make('Local Identity')->schema([
                Forms\Components\TextInput::make('identity_no')->label('KTP (Identity Number)'),
                Forms\Components\TextInput::make('family_card_no')->label('KK (Family Card Number)'),
                Forms\Components\TextInput::make('bpjs_tk_no')->label('BPJS TK No'),
                Forms\Components\TextInput::make('bpjs_health_no')->label('BJPS Health No'),
                Forms\Components\TextInput::make('ssn_no')->label('SSN No'),
            ]),
            Forms\Components\Fieldset::make('Bank Account Info')->schema([
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'bank', label: 'Bank', model: TenancyHelper::addWhereCurrentCompany(ResBank::class), model_label: 'name'),
                Forms\Components\TextInput::make('bank_account_no'),
            ]),
            Forms\Components\Fieldset::make('Health Insurance')->schema([
                ...FilamentComponentHelper::generateSelectJsonForms(field: 'health_insurance_provider', label: 'Health Insurance Provider', model: TenancyHelper::addWhereCurrentCompany(HrInsuranceProvider::class), model_label: 'name'),
                Forms\Components\TextInput::make('health_insurance_no')
            ]),
            Forms\Components\Fieldset::make('Passport Info')->schema([
                Forms\Components\TextInput::make('passport_no'),
                Forms\Components\DatePicker::make('passport_issue_date'),
                Forms\Components\TextInput::make('passport_issue_place'),
                Forms\Components\DatePicker::make('passport_expiry_date'),
            ]),
            Forms\Components\Fieldset::make('Work Permit Info')->schema([
                Forms\Components\TextInput::make('wp_no'),
                Forms\Components\TextInput::make('wp_visa_no'),
                Forms\Components\DatePicker::make('wp_expiry_date'),
                Forms\Components\DatePicker::make('wp_visa_expiry_date'),
                FilamentComponentHelper::generateFileUploadImageAndPdf([
                    'id' => 'wp_document_url',
                    'label' => 'WP Document',
                    'placeholder' => '',
                    'prefix' => 'work_permit',
                    'folder' => 'document/work_permit',
                    'required' => false,
                    'min_size' => 0,
                    'max_size' => 1024 * 20, // 10Mb
                ]),
                Forms\Components\Toggle::make('is_non_resident'),
            ])
        ];
    }

    public static function getFormSalaryInfo()
    {
        return [
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'salary_currency', label: 'Salary Currency', model: ResCurrency::class, model_label: 'name'),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'salary_cost_center', label: 'Salary Cost Center', model: TenancyHelper::addWhereCurrentCompany(HrDegree::class), model_label: 'name'),
            Forms\Components\TextInput::make('salary_ctc')
                ->currencyMask(thousandSeparator: '.', decimalSeparator: ',', precision: 0)
                ->nullable(),
            Forms\Components\TextInput::make('salary_base')
                ->currencyMask(thousandSeparator: '.', decimalSeparator: ',', precision: 0)
                ->nullable(),
            Forms\Components\Select::make('salary_mode')->options([
                'Bank' => 'Bank',
                'Cash' => 'Cash',
                'Cheque' => 'Cheque',
            ])->default('Bank'),
            Forms\Components\Select::make('salary_period')->options([
                'Hourly' => 'Hourly',
                'Monthly' => 'Monthly',
            ])->default('Monthly'),
            Forms\Components\TextInput::make('payroll_reg_no'),
        ];
    }

    public static function getFormSkillAndResume()
    {
        return [
            Forms\Components\Textarea::make('skills'),
            Forms\Components\Textarea::make('resumes'),
        ];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                ...self::getFormMain(),
                Forms\Components\Tabs::make('Tabs')
                    ->tabs([
                        Forms\Components\Tabs\Tab::make('Work Info')
                            ->schema([
                                // ...
//                                Forms\Components\Fieldset::make('Work Info')
//                                    ->schema([...self::getFormWorkInfo()])
//                                    ->columns(2),
                                ...self::getFormWorkInfo()
                            ])->columns(3),
                        Forms\Components\Tabs\Tab::make('Date & Contract')
                            ->schema([
                                // ...
                                ...self::getFormContract()
                            ])->columns(3),
                        Forms\Components\Tabs\Tab::make('Address & Contact')
                            ->schema([
                                // ...
                                ...self::getFormAddressAndContact()
                            ])->columns(3),
                        Forms\Components\Tabs\Tab::make('Personal Information')
                            ->schema([
                                // ...
                                ...self::getFormPersonalInformation()
                            ])->columns(3),
                        Forms\Components\Tabs\Tab::make('Personal Identity')
                            ->schema([
                                // ...
                                ...self::getFormPersonalIdentity()
                            ])->columns(3),
                        Forms\Components\Tabs\Tab::make('Salary')
                            ->schema([
                                // ...
                                ...self::getFormSalaryInfo()
                            ])->columns(3),
                        Forms\Components\Tabs\Tab::make('Skills & Resume')
                            ->schema([
                                // ...
                                ...self::getEducationAndSkillsFormSchema()
                            ])->columns(3),
                        Forms\Components\Tabs\Tab::make('Documents')
                            ->schema([
                                // ...
                                ...self::getRepeaterDocumentsFormSchema()
                            ])->columns(3),
                    ])
                    ->columnSpanFull()
                ,

                //                ...FilamentComponentHelper::generateSelectJsonForms(field: 'job_applicant', label: 'Job Applicant', model: TenancyHelper::addWhereCurrentCompany( HrJob::class), model_label: 'name'),


//                Forms\Components\Textarea::make('add_fields'),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->headerActions([
                HrEmployeeImportExcelAction::make('import')
                    ->label('Import Employee')
                    ->button()
                    ->color('success')
            ])
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('date_start_contract')
                    ->date(),
                Tables\Columns\TextColumn::make('work_email')
                    ->label('Kontak')
                    ->formatStateUsing(fn($record) => new HtmlString("
                        <table>
                            <tr><td><strong>Mobile:</strong></td><td>{$record->work_mobile}</td></tr>
                            <tr><td><strong>Phone:</strong></td><td>{$record->work_phone}</td></tr>
                            <tr><td><strong>Email:</strong></td><td>{$record->work_email}</td></tr>
                        </table>
                    "))
                    ->html()
                ,
                Tables\Columns\TextColumn::make('company_id')
                    ->label('Company')
                    ->formatStateUsing(function ($record) {
                        $company = $record->company_row['name'] ?? '';
                        $department = $record->department_row['name'] ?? '';
                        $job = $record->job_row['name'] ?? '';
                        return new HtmlString("
                        <table>
                            <tr><td><strong>Company:</strong></td><td>{$company}</td></tr>
                            <tr><td><strong>Department:</strong></td><td>{$department}</td></tr>
                            <tr><td><strong>Job Position:</strong></td><td>{$job}</td></tr>
                        </table>
                    ");
                    })
                    ->html()
                ,
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            ])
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
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHrEmployees::route('/'),
            'create' => Pages\CreateHrEmployee::route('/create'),
            'edit' => Pages\EditHrEmployee::route('/{record}/edit'),
        ];
    }
}
