<?php

namespace App\Filament\Resources;

use App\Helpers\FilamentComponentHelper;
use App\Helpers\FileHelper;
use App\Helpers\YoutubeHelper;
use App\Models\Resources\ResAdministrativeDivision;
use App\Models\HrEducation;
use App\Models\HrMaritalStatus;
use Awcodes\TableRepeater\Components\TableRepeater;
use Awcodes\TableRepeater\Header;
use Filament\Forms\Components\Builder;
use Filament\Resources\Resource;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Tabs\Tab;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Components\Split;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Tabs;
use Filament\Forms\Components\Fieldset;

class HrEmployeeMethods
{
    public static function getRequirementsCheckboxlistFormSchema($requirements): array
    {
        $options = [];
        foreach ($requirements as $requirement) {
            $options[$requirement['id']] = $requirement['description'];
        }
        return [Forms\Components\CheckboxList::make('questions_ids')
            ->label('Persyaratan')
            ->options($options)
            ->reactive()
            ->afterStateUpdated(function ($state, callable $set) {
                $requirements = Requirement::whereIn('id', $state)->get();
                if ($requirements) {
                    $set('answer_requirements', $requirements->map(function ($requirement) {
                        $requirementRow = $requirement;
                        $requirementRow['answer'] = true;
                        return $requirementRow;
                    }));
                } else {
                    $set('answer_requirements', []);
                }
            })
            ->rules(['required', 'array', 'min:' . count($requirements)])
            ->required(true)
            ->validationMessages(['required' => 'Wajib di isi', 'array' => 'Wajib disimpan sebagai array', 'min' => 'Wajib memenuhi semua syarat'])
        ];
    }


    public static function getPersonalInfoFormSchema()
    {
        return [Forms\Components\TextInput::make('name')
            ->label('Nama')
            ->required()
            ->maxLength(255),
            Forms\Components\TextInput::make('phone')
                ->label('Nomoh HP')
                ->tel()
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('email')
                ->label('Email')
                ->email()
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('age')
                ->label('Usia')
                ->required()
                ->numeric()
                ->minValue(15)
                ->default(15),
            Forms\Components\DatePicker::make('birth_date')
                ->label('Tanggal Lahir')
                ->required(),
            Forms\Components\Select::make('marital_status_id')
                ->label('Status Pernikahan')
                ->options(HrMaritalStatus::all()->pluck('name', 'id'))
                ->reactive()
                ->required()
                ->afterStateUpdated(function ($state, callable $set) {
                    $marital_status = HrMaritalStatus::find($state);
                    if ($marital_status) {
                        $set('marital_status', $marital_status->toArray());
                    } else {
                        $set('marital_status', '{}');
                    }
                }),
            Forms\Components\Hidden::make('marital_status'),
            Forms\Components\Select::make('total_children')
                ->label('Jumlah Anak/Tanggungan')
                ->required()
                ->options([
                    0 => 'K0 (Belum Memiliki Anak)',
                    1 => 'K1 (Kaluarga anak 1)',
                    2 => 'K2 (Kaluarga anak 2)',
                    3 => 'K3 (Kaluarga anak >= 3)',
                ])
                ->default(0)
                ->selectablePlaceholder(false),
            Forms\Components\TextInput::make('identity_number')
                ->label('Nomor KTP')
                ->required()
                ->minLength(16)
                ->maxLength(16)
                ->default(null),
            Forms\Components\Textarea::make('address')
                ->label('Alamat')
                ->required(),

            Forms\Components\Select::make('province_id')
                ->label('Provinsi')
                ->required(true)
                ->options(ResAdministrativeDivision::where('country_code', 'ID')->where('level', 1)->pluck('name', 'id'))
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set) {
                    $administrative_level = ResAdministrativeDivision::find($state);
                    if ($administrative_level) {
                        $set('province', $administrative_level->toArray());
                    } else {
                        $set('province', '{}');
                    }
                }),

            Forms\Components\Select::make('city_id')
                ->label('Kab/Kota')
                ->options(function (callable $get) {
                    $provinceId = $get('province_id');
                    if ($provinceId) {
                        return ResAdministrativeDivision::where('country_code', 'ID')->where('parent_code', ResAdministrativeDivision::find($provinceId)->code)->pluck('name', 'id');
                    }
                    return [];
                })
                ->required()
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set) {
                    $administrative_level = ResAdministrativeDivision::find($state);
                    if ($administrative_level) {
                        $set('city', $administrative_level->toArray());
                    } else {
                        $set('city', '{}');
                    }
                }),

            Forms\Components\Select::make('district_id')
                ->label('Kecamatan')
                ->options(function (callable $get) {
                    $cityId = $get('city_id');
                    if ($cityId) {
                        return ResAdministrativeDivision::where('country_code', 'ID')->where('parent_code', ResAdministrativeDivision::find($cityId)->code)->pluck('name', 'id');
                    }
                    return [];
                })
                ->required()
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set) {
                    $administrative_level = ResAdministrativeDivision::find($state);
                    if ($administrative_level) {
                        $set('district', $administrative_level->toArray());
                    } else {
                        $set('district', '{}');
                    }
                }),

            Forms\Components\Select::make('village_id')
                ->label('Desa/Kelurahan')
                ->required()
                ->options(function (callable $get) {
                    $districtId = $get('district_id');
                    if ($districtId) {
                        return ResAdministrativeDivision::where('country_code', 'ID')->where('parent_code', ResAdministrativeDivision::find($districtId)->code)->pluck('name', 'id');
                    }
                    return [];
                })
                ->reactive()
                ->afterStateUpdated(function ($state, callable $set) {
                    $administrative_level = ResAdministrativeDivision::find($state);
                    if ($administrative_level) {
                        $set('village', $administrative_level->toArray());
                    } else {
                        $set('village', '{}');
                    }
                }),

            Forms\Components\Hidden::make('province'),
            Forms\Components\Hidden::make('city'),
            Forms\Components\Hidden::make('district'),
            Forms\Components\Hidden::make('village'),
            Forms\Components\TextInput::make('postal_code')
                ->label('Kode Pos')
                ->required()
                ->minLength(5)
                ->maxLength(5)
                ->default(null),
            Forms\Components\TextInput::make('rt_rw')
                ->label('RT/RW')
                ->required()
                ->maxLength(255)
                ->default(null)];
    }


    public static function getHrEducationAndSkillsFormSchema()
    {
        return [
            TableRepeater::make('HrEducations')->label('Pendidikan')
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
                        ->options(HrEducation::all()->pluck('name', 'name'))
                        ->required(),
                    Forms\Components\TextInput::make('name')
                        ->label('Nama Sekolah/Universitas')
                        ->maxLength(255)
                        ->required(),
                    Forms\Components\TextInput::make('start_year')
                        ->label('Tahun Masuk')
                        ->required()
                        ->numeric()
                        ->minValue(1970)
                        ->maxValue(intval(date('Y')))
                        ->default(2000),
                    Forms\Components\TextInput::make('end_year')
                        ->label('Tahun Keluar')
                        ->required()
                        ->numeric()
                        ->minValue(1975)
                        ->maxValue(intval(date('Y')))
                        ->default(2005),
                    Forms\Components\TextInput::make('gpa_value')
                        ->label('Nilai NEM (SD,SMP,SMA) / IPK (D1,D3,S1,S2,S3)')
                        ->required()
                        ->numeric()
                        ->default(3),
                ])
                ->rules(['required', 'array', 'min:1'])
                ->validationMessages(['required' => 'Form ini harus diisi.', 'min' => 'Form Wajib diisi'])
                ->default([
                    ['type' => '', 'name' => '', 'start_year' => intval(date('Y')),
                        'end_year' => intval(date('Y')), 'gpa_value' => 3]
                ],),
            TableRepeater::make('skills')->label('Ketrampilan/Skill')
                ->headers([
                    Header::make('title')->label('Ketrampilan')->width('150px'),
                ])
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Ketrampilan')
                        ->placeholder('Isi keterampilan yang anda miliki')
                        ->required(),
                ])
                ->rules(['required', 'array', 'min:1'])
                ->validationMessages(['required' => 'Form ini harus diisi.', 'min' => 'Form Wajib diisi'])
                ->default([
                    ['title' => '']
                ],),
            TableRepeater::make('trainings')->label('Training/Sertifikasi')
                ->headers([
                    Header::make('title')->label('Nama Training')->width('150px'),
                    Header::make('year')->label('Tahun Training')->width('150px'),
                    Header::make('organizer')->label('Penyelenggara Training')->width('150px'),
                ])
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Nama Training')
                        ->placeholder('Isi keterampilan yang anda miliki')
                        ->required(),
                    Forms\Components\TextInput::make('year')
                        ->label('Tahun Training')
                        ->required()
                        ->numeric()
                        ->minValue(1970)
                        ->maxValue(intval(date('Y')))
                        ->default(2000),
                    Forms\Components\TextInput::make('organizer')
                        ->label('Penyelenggara Training')
                        ->placeholder('Isi nama penyelenggara Training/Sertifikasi')
                        ->required(),
                ])->rules(['required', 'array', 'min:1'])
                ->validationMessages(['required' => 'Form ini harus diisi.', 'min' => 'Form Wajib diisi'])
                ->default([
                    ['title' => '', 'organizer' => '', 'year' => intval(date('Y')),]
                ],),
        ];
    }

    public static function getDocumentsFormSchema(): array
    {
        return [

            FilamentComponentHelper::generateFileUploadPdf([
                'id' => 'cv_url',
                'label' => 'Curriculum Vitae',
                'placeholder' => '',
                'prefix' => 'cv',
                'folder' => 'document/cv',
                'required' => true,
                'min_size' => 0,
                'max_size' => 1024 * 5, // 10Mb
            ]),

            FilamentComponentHelper::generateFileUploadImageAndPdf([
                'id' => 'photo_url',
                'label' => 'Pas Foto',
                'placeholder' => '',
                'prefix' => 'photo',
                'folder' => 'document/photo',
                'required' => true,
                'min_size' => 0,
                'max_size' => 1024 * 5, // 10Mb
            ]),

            FilamentComponentHelper::generateFileUploadImageAndPdf([
                'id' => 'identity_card_url',
                'label' => 'KTP',
                'placeholder' => '',
                'prefix' => 'identity_card',
                'folder' => 'document/identity_card',
                'required' => true,
                'min_size' => 0,
                'max_size' => 1024 * 5, // 10Mb
            ]),
            FilamentComponentHelper::generateFileUploadImageAndPdf([
                'id' => 'family_card_url',
                'label' => 'KK',
                'placeholder' => '',
                'prefix' => 'family_card',
                'folder' => 'document/family_card',
                'required' => true,
                'min_size' => 0,
                'max_size' => 1024 * 5, // 10Mb
            ]),
            FilamentComponentHelper::generateFileUploadImageAndPdf([
                'id' => 'drive_license_url',
                'label' => 'SIM (Untuk Operator)',
                'placeholder' => 'Upload SIM',
                'prefix' => 'drive_license',
                'folder' => 'document/drive_license',
                'required' => false,
                'min_size' => 0,
                'max_size' => 1024 * 5, // 10Mb
            ]),
            FilamentComponentHelper::generateFileUploadImageAndPdf([
                'id' => 'operator_license_url',
                'label' => 'SIO (Jika Memiliki) Untuk Operator',
                'placeholder' => 'Upload SIO',
                'prefix' => 'operator_license',
                'folder' => 'document/operator_license',
                'required' => false,
                'min_size' => 0,
                'max_size' => 1024 * 5, // 10Mb
            ]),
            FilamentComponentHelper::generateFileUploadImageAndPdf([
                'id' => 'degree_certificate_url',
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
                        'id' => 'file',
                        'label' => 'Sertifikat',
                        'placeholder' => '',
                        'prefix' => 'certificate',
                        'folder' => 'document/certificate',
                        'required' => false,
                        'min_size' => 0,
                        'max_size' => 1024 * 5, // 10Mb
                    ]),
                ])
                ->default([
                    ['id' => 'file']
                ],),

        ];
    }

    public static function getDocumentsViewSchema($applicant): array
    {
        return [
            Tabs::make('Tabs')
                ->tabs([
                    Tabs\Tab::make('Curriculum Vitae')
                        ->schema([
                            ViewField::make('cv_url_preview')
                                ->label('Preview Curriculum Vitae')
                                ->view('components.preview-file',
                                    [
                                        'path' => $applicant->cv_url,
                                        'name' => 'Curriculum Vitae',
                                        'type' => FileHelper::getFileType($applicant->cv_url),
                                    ]),
                        ])->extraAttributes(['class' => '']),
                    Tabs\Tab::make('Pas Foto')
                        ->schema([
                            ViewField::make('photo_url_preview')
                                ->label('Preview Pas Foto')
                                ->view('components.preview-file',
                                    [
                                        'path' => $applicant->photo_url,
                                        'name' => 'Pas Foto',
                                        'type' => FileHelper::getFileType($applicant->photo_url)
                                    ]),
                        ])->extraAttributes(['class' => '']),
                    Tabs\Tab::make('KTP')
                        ->schema([
                            ViewField::make('identity_card_url_preview')
                                ->label('Preview KTP')
                                ->view('components.preview-file',
                                    [
                                        'path' => $applicant->identity_card_url,
                                        'name' => 'KTP',
                                        'type' => FileHelper::getFileType($applicant->identity_card_url)
                                    ]),
                        ])->extraAttributes(['class' => '']),
                    Tabs\Tab::make('KK')
                        ->schema([
                            ViewField::make('family_card_url_preview')
                                ->label('Preview KK')
                                ->view('components.preview-file',
                                    [
                                        'path' => $applicant->family_card_url,
                                        'name' => 'KK',
                                        'type' => FileHelper::getFileType($applicant->family_card_url)
                                    ]),
                        ])->extraAttributes(['class' => '']),
                    Tabs\Tab::make('SIM')
                        ->schema([
                            ViewField::make('drive_license_url_preview')
                                ->label('Preview SIM')
                                ->view('components.preview-file',
                                    [
                                        'path' => $applicant->drive_license_url,
                                        'name' => 'SIM',
                                        'type' => FileHelper::getFileType($applicant->drive_license_url)
                                    ]),
                        ])->extraAttributes(['class' => '']),
                    Tabs\Tab::make('SIO')
                        ->schema([
                            ViewField::make('operator_license_url_preview')
                                ->label('Preview SIO')
                                ->view('components.preview-file',
                                    [
                                        'path' => $applicant->operator_license_url,
                                        'name' => 'SIO',
                                        'type' => FileHelper::getFileType($applicant->operator_license_url)
                                    ]),
                        ])->extraAttributes(['class' => '']),
                    Tabs\Tab::make('Ijazah')
                        ->schema([
                            ViewField::make('degree_certificate_url_preview')
                                ->label('Preview Ijazah')
                                ->view('components.preview-file',
                                    [
                                        'path' => $applicant->degree_certificate_url,
                                        'name' => 'Ijazah',
                                        'type' => FileHelper::getFileType($applicant->degree_certificate_url)
                                    ]),
                        ])->extraAttributes(['class' => '']),
                    Tabs\Tab::make('Video Keaslian SIM/SIO')
                        ->schema([
                            ViewField::make('video_sim_sio_url_preview')
                                ->label('Preview Video Keaslian SIM/SIO')
                                ->view('components.preview-youtube',
                                    [
                                        'path' => YoutubeHelper::convertToEmbed($applicant->video_sim_sio_url),
                                        'name' => 'Video Keaslian SIM/SIO',
                                    ]),
                        ])->extraAttributes(['class' => '']),
                    Tabs\Tab::make('Video Operasi')
                        ->schema([
                            ViewField::make('video_operation_url_preview')
                                ->label('Preview Video Operasi')
                                ->view('components.preview-youtube',
                                    [
                                        'path' => YoutubeHelper::convertToEmbed($applicant->video_operation_url),
                                        'name' => 'Video Operasi',
                                    ]),
                        ])->extraAttributes(['class' => '']),
                    Tabs\Tab::make('Sertifikat Keahlian')
                        ->schema([
                            ...self::getCertificationsViewFields($applicant->certifications)
                        ])->extraAttributes(['class' => '']),
                ])->columns(2)
        ];
    }

    public static function getCertificationsViewFields($certifications)
    {
        $viewFields = [];
        foreach ($certifications as $idx => $certification) {
            $viewFields[] = ViewField::make('certificate_' . $idx . '_preview')
                ->label('Preview Certification ' . $idx)
                ->view('components.preview-file',
                    [
                        'path' => $certification['file'],
                        'name' => 'Certification ' . $idx,
                        'type' => FileHelper::getFileType($certification['file'])
                    ]);
        }
        return $viewFields;
    }

    public static function getHistoriesViewSchema($applicant): array
    {
        return [
            Tabs::make('Tabs Histories')
                ->tabs([
                    Tabs\Tab::make('Open Histories')
                        ->schema([
                            Fieldset::make('Open Detail')
                                ->schema([
                                    ViewField::make('open_detail')
                                        ->label('Preview Open Detail')
                                        ->view('components.preview-detail-table',
                                            [
                                                'data' => [
                                                    'Start Opened At' => $applicant->start_opened_at,
                                                    'Start Opened By' => $applicant->start_opened_by,
                                                    'Last Opened At' => $applicant->last_opened_at,
                                                    'Last Opened By' => $applicant->last_opened_by,
                                                ]
                                            ]),
                                ]),
                            Fieldset::make('List Open History')
                                ->schema([
                                    ViewField::make('open_histories_preview')
                                        ->label('Preview Open Histories')
                                        ->view('components.preview-table',
                                            [
                                                'list' => $applicant->open_histories,
                                            ]),
                                ]),
                        ])->extraAttributes(['class' => '']),
                    Tabs\Tab::make('Process Histories')
                        ->schema([
                            Fieldset::make('Process Detail')
                                ->schema([
                                    ViewField::make('process_detail')
                                        ->label('Preview Process Detail')
                                        ->view('components.preview-detail-table',
                                            [
                                                'data' => [
                                                    'Start Processed At' => $applicant->start_processed_at,
                                                    'Start Processed By' => $applicant->start_processed_by,
                                                    'Last Processed At' => $applicant->last_processed_at,
                                                    'Last Processed By' => $applicant->last_processed_by,
                                                ]
                                            ]),
                                ]),
                            Fieldset::make('List Process History')
                                ->schema([
                                    ViewField::make('process_histories_preview')
                                        ->label('Preview Process Histories')
                                        ->view('components.preview-table',
                                            [
                                                'list' => $applicant->process_histories,
                                            ]),
                                ]),
                        ])->extraAttributes(['class' => '']),
                ])->columns(2)
        ];
    }


    public static function getCommentsViewSchema($applicant): array
    {
        return [
            ViewField::make('comments_preview')
                ->label('Preview Comments Histories')
                ->view('components.preview-table',
                    [
                        'list' => $applicant->comments,
                    ]),
        ];
    }

    public static function getRequirementsBlockFormSchema($has_requirements, $requirements): array
    {
        if ($has_requirements) {
            if (count($requirements) > 0) {
                $values = [];
                $blocks = [];
                foreach ($requirements as $requirement) {
                    $values[] = [
                        'type' => 'requirement_' . $requirement['id'],
                        'data' => [
                            'requirement_id' => $requirement['id'],
//                            'answer' => false,
                        ]
                    ];
                    $blocks[] = Builder\Block::make('requirement_' . $requirement['id'])->label($requirement['name'])
                        ->schema([
                            Forms\Components\Hidden::make('requirement_id')->default($requirement['id'])->required(),
                            Forms\Components\Checkbox::make('answer')->label($requirement['description'])->accepted(),
                            // ...
                        ]);
                }
//                Notification::make()->success()->title('A')->send();
                $builder = [Builder::make('answer_requirements')
                    ->blocks($blocks)->reorderable(false)
                    ->deletable(false)
                    ->addable(false)->default($values)];
//                dd($builder);
                return $builder;
            } else {
//                Notification::make()->success()->title('B')->send();
                return [];
            }
        } else {
//            Notification::make()->success()->title('C')->send();
            return [];
        }
    }

}
