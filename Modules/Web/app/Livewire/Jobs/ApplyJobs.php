<?php

namespace Modules\Web\Livewire\Jobs;

use App\Filament\Forms\Components\FileUpload;
use App\Helpers\EmailHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResCompany;
use Carbon\Carbon;
use App\Helpers\FilamentComponentHelper;
use App\Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Livewire\Component;
use Illuminate\Contracts\View\View;
use Filament\Forms\Components\Builder;
use Awcodes\TableRepeater\Components\TableRepeater;
use Awcodes\TableRepeater\Header;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Modules\Email\Models\EmailOutgoingServer;
use Modules\Email\Models\EmailTemplate;
use Modules\HumanResource\Models\HrJob;
use Modules\Marketing\Models\UtmMedium;
use Modules\Marketing\Models\UtmSource;
use Modules\Recruitment\Filament\Resources\RecApplicationResource;
use Modules\Recruitment\Models\RecApplication;
use Modules\Recruitment\Models\RecJobOpening;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;
use Modules\Recruitment\Models\RecStage;
use Modules\Recruitment\Models\RecStageStatus;
use Jantinnerezo\LivewireAlert\Enums;
use Modules\Recruitment\Settings\RecruitmentSetting;
use Livewire\Attributes\On;

class ApplyJobs extends Component implements HasForms
{
    use InteractsWithForms;

    public RecJobOpening $job_opening;

    public ?array $data = [];

    public function mount($id): void
    {
        try {
            $job = RecJobOpening::find($id);
            if (!$job) {
                LivewireAlert::title('Gagal!')->position('center')
                    ->text('Tidak ditemukan job/pekerjaan')
                    ->error()
                    ->withOptions([
                        Enums\Option::Timer->value => null,
                        'width' => '400px',
                        'background' => '#f0f0f0',
                        'customClass' => ['popup' => 'animate__animated animate__bounceIn'],
                        'allowOutsideClick' => false,
                    ])
                    ->withConfirmButton('Ok')
//                    ->withCancelButton('Cancel')
//                    ->withDenyButton('Delete')
                    ->onConfirm('gotoJobOpenings')
//                    ->onDeny('deleteFile', ['id' => $this->fileId])
//                    ->onDismiss('cancelAction', ['id' => $this->fileId])
                    ->show();
                $this->job_opening = new RecJobOpening();
                $this->form->fill();
                return;
            }
            $this->job_opening = $job;
            $this->form->fill();
        } catch (\Throwable $e) {
            LivewireAlert::title('Gagal!')->position('center')
                ->text('Terjadi kegagalan: ' . $e->getMessage())
                ->error()
                ->withOptions([
                    Enums\Option::Timer->value => null,
                    'width' => '400px',
                    'background' => '#f0f0f0',
                    'customClass' => ['popup' => 'animate__animated animate__bounceIn'],
                    'allowOutsideClick' => false,
                ])
                ->withConfirmButton('Ok')
//                    ->withCancelButton('Cancel')
//                    ->withDenyButton('Delete')
                ->onConfirm('gotoJobOpenings')
//                    ->onDeny('deleteFile', ['id' => $this->fileId])
//                    ->onDismiss('cancelAction', ['id' => $this->fileId])
                ->show();
            $this->job_opening = new RecJobOpening();
            $this->form->fill();
            return;
        }
    }

    public function form(Form $form): Form
    {
        $options = [];
        $map_options = [];
        foreach ($this->job_opening->requirement_rows as $requirement) {
            if(empty($requirement['id'])) continue;
            $options[$requirement['id']] = $requirement['description'];
            $map_options[$requirement['id']] = ["type" => "main", "description" => $requirement['description']];
        }
        foreach ($this->job_opening->other_requirements as $requirement) {
            if(empty($requirement['description'])) continue;
            $options[Str::slug($requirement['description'])] = $requirement['description'];
            $map_options[Str::slug($requirement['description'])] = ["type" => "other", "description" => $requirement['description']];
        }
        return $form
            ->schema([
                Forms\Components\Wizard::make([
                    Forms\Components\Wizard\Step::make('Requirements')
                        ->hidden(count($options) == 0)
                        ->schema(RecApplicationResource::getRequirementsCheckboxlistFormSchema($this->job_opening->requirement_rows, $this->job_opening->other_requirements)),

                    Forms\Components\Wizard\Step::make('Personal Information')
                        ->schema(RecApplicationResource::getPersonalInfoFormSchema(true))->columns(4),


                    /*
                                        Forms\Components\Wizard\Step::make('Questions')
                                            ->schema([
                                                Forms\Components\Repeater::make('answer_questions')
                                                    ->schema([
                                                        Forms\Components\TextInput::make('question')
                                                            ->label('Question')
                                                            ->required(),
                                                    ])
                    //                                ->hidden(fn ($get) => !$get('has_questions')),
                                            ])
                    //                        ->hidden(fn ($get) => !$get('has_questions'))
                                        ,
                    */
                    Forms\Components\Wizard\Step::make('Pendidikan dan Ketrampilan')
                        ->schema(RecApplicationResource::getEducationAndSkillsFormSchema(true))
                        ->columns(1),
//
                    Forms\Components\Wizard\Step::make('Documents')
                        ->schema(RecApplicationResource::getDocumentsFormSchema(true))
                        ->columns(3),
                ])->columnSpanFull()
                    ->submitAction(new HtmlString(Blade::render(<<<BLADE
                        <x-filament::button
                            type="submit"
                            size="sm"
                        >
                            <span wire:loading.remove>Submit</span>
                            <span wire:loading>Submitting...</span>
                        </x-filament::button>
                    BLADE
                    ))),
//                    ->submitAction(new HtmlString(Blade::render(<<<BLADE
//                                <x-filament::button
//                                  type="button"
//                                    size="sm"
//                                    id="submit-btn"
//                                    onclick="handleSubmit()"
//                                >
//                                    Submit
//                                </x-filament::button>
//                            BLADE
//                    ))),
            ])
            ->statePath('data')
            ->model(RecApplication::class);
    }

    private function showSwalLoading(): void
    {
        LivewireAlert::title('Loading...')->position('center')
            ->html("<center><img src='" . asset('images/hourglass.gif') . "' alt=''/> </center>")
            ->warning()
//            ->html()
            ->withOptions([
                Enums\Option::Timer->value => null,
                'width' => '400px',
                'background' => '#ffffff',
                'customClass' => ['popup' => 'animate__animated animate__bounceIn'],
                'allowOutsideClick' => false,
            ])
            ->show();
    }


    #[On('beforeCreate')]
    public function beforeCreate()
    {
        $this->showSwalLoading();
//        $this->dispatch('creating');
    }

//    #[On('creating')]
    public function create(): void
    {
        $data = $this->form->getState();
        foreach ($data['certifications'] as $key => $value) {
            $data['documents'][] = [
                "file_url" => $value['file_url'],
                "name" => "Sertifikat " . ($key + 1),
                "type" => "certificate",
                "file_type" => $value['file_type'],
                "mime_type" => $value['mime_type'],
                "file_size" => $value['file_size'],
            ];
        }

        $documents = array_map(function ($doc) {
            return array_merge($doc, [
                'module_name' => 'Recruitment',
                'table_name' => 'rec_applications',
                'source_name' => 'job_opening', // bisa diganti sesuai konteks
            ]);
        }, $data['documents']);

        $utmSource = UtmSource::query()->where('code','direct')->first();
        $utmMedium = UtmMedium::query()->where('code','website')->first();

        $data['utm_source_id'] = $utmSource->id;
        $data['utm_medium_row'] = $utmMedium->toArrayJson();
        $data['utm_medium_id'] = $utmMedium->id;
        $data['utm_source_row'] = $utmSource->toArrayJson();

//        dd($data);

//        unset($data['questions_ids']);
        if (!empty($data['marital_status_id'])) {
            $data['marital_code'] = $data['marital_status_row']['code'] . '' . $data['total_children'];
        }
//        $data['administrative_levels'] = [$data['province'],[$data['city'],$data['district'],$data['village']]];
        $data['job_opening_id'] = $this->job_opening->id;
        $data['job_opening_row'] = $this->job_opening->toArrayJson();

        $recruitmentSetting = app(RecruitmentSetting::class);
        $validationActive = $recruitmentSetting->application_is_using_validation ?? true;
        $validationIdentifier = $recruitmentSetting->application_identifier_column ?? 'identity_no';
        $validationTimeValue = $recruitmentSetting->application_validation_time ?? 3;
        $validationTimeUnit = $recruitmentSetting->application_validation_time_unit ?? 'months';


        $now = Carbon::now();
        if ($validationActive) {
            switch ($validationTimeUnit) {
                case 'days':
                    $timesAgo = $now->subDays($validationTimeValue);
                    break;
                case 'weeks':
                    $timesAgo = $now->subMonths($validationTimeValue);
                    break;
                case 'months':
                    $timesAgo = $now->subMonths($validationTimeValue);
                    break;
                case 'years':
                    $timesAgo = $now->subYears($validationTimeValue);
                    break;
                default:
                    $timesAgo = $now->subMonths($validationTimeValue);
            }

            $data['identity_no'] = str_replace(".", "", $data['identity_no']);

            $applicantBefore = RecApplication::where($validationIdentifier, $data[$validationIdentifier])
                ->where('created_at', '>=', $timesAgo)
                ->first();
        } else {
            $applicantBefore = false;
        }

        if ($applicantBefore) {
            $createdAt = Carbon::parse($applicantBefore->created_at);
            switch ($validationTimeUnit) {
                case 'days':
                    $createAtTimesAgo = $createdAt->subDays($validationTimeValue);
                    break;
                case 'weeks':
                    $createAtTimesAgo = $createdAt->subMonths($validationTimeValue);
                    break;
                case 'months':
                    $createAtTimesAgo = $createdAt->subMonths($validationTimeValue);
                    break;
                case 'years':
                    $createAtTimesAgo = $createdAt->subYears($validationTimeValue);
                    break;
                default:
                    $createAtTimesAgo = $createdAt->subMonths($validationTimeValue);
            }
            $canApplyAgainDate = $createAtTimesAgo->format('d F Y');

//            $this->js('hideSwalLoading()');
//            usleep(500);
            LivewireAlert::title('Peringatan !')->position('center')
                ->text('Anda sudah pernah melamar di perusahaan kami yakni di pekerjaan : ' . $applicantBefore->job_opening_row['title'] . ' (Anda dapat melamar kembali setelah ' . $canApplyAgainDate . ')')
                ->warning()
                ->withOptions([
                    Enums\Option::Timer->value => null,
                    'width' => '400px',
                    'background' => '#f0f0f0',
                    'customClass' => ['popup' => 'animate__animated animate__bounceIn'],
                    'allowOutsideClick' => false,
                ])
                ->withConfirmButton('Ok')
//                    ->withCancelButton('Cancel')
//                    ->withDenyButton('Delete')
                ->onConfirm('gotoJobOpenings')
//                    ->onDeny('deleteFile', ['id' => $this->fileId])
//                    ->onDismiss('cancelAction', ['id' => $this->fileId])
                ->show();
        } else {
            $stage = RecStage::query()->orderBy('sequence', 'ASC')->first();
            $stage_status = RecStageStatus::query()->orderBy('sequence', 'ASC')->first();
            $data['stage_id'] = $stage->id;
            $data['stage_row'] = $stage->toArrayJson();
            $data['stage_status_id'] = $stage_status->id;
            $data['stage_status_row'] = $stage_status->toArrayJson();
//            dd($data);
//
//            $columns = [
//                "requirement_ids",
//                "job_row",
//                "marital_status_row",
//                "current_country_row",
//                "current_state_row",
//                "current_city_row",
//                "current_sub_district_row",
//                "current_village_row",
//                "permanent_state_row",
//                "permanent_city_row",
//                "permanent_sub_district_row",
//                "permanent_village_row",
//                "stage_row",
//                "stage_status_row"
//            ];
//
//// Unset each column name
//            foreach ($columns as $key) {
//                unset($data[$key]);
//            }
//
//            $columns = [
//                "requirement_ids",
//                "resumes",
//                "skills",
//                "certifications",
//                "documents"
//            ];
//            foreach ($columns as $key) {
//                $data[$key] = json_encode($data);
//            }

//            dd($data);
            $record = RecApplication::create($data);
            if ($record) {
//                $this->form->model($record)->saveRelationships();
                foreach ($documents as $doc) {
                    $record->documents()->create($doc);
                }

                try {
                    $company = TenancyHelper::getCurrentCompany();                    $outgoingServerId = $recruitmentSetting->default_outgoing_server_id;
                    $outgoingServer = EmailOutgoingServer::find($outgoingServerId);
                    $emailTemplateId = $recruitmentSetting->default_email_template_id;
                    $emailTemplate = EmailTemplate::find($emailTemplateId);
                    EmailHelper::sendEmail(
                        messageable: $record,
                        typeable: $outgoingServer,
                        template: $emailTemplate,
                        to: $data['email'],
                        data: [
                            'object' => [
                                'company' => $company->toArray(),
                                'application' => $record->toArray(),
                            ]
                        ],
                        subject: $emailTemplate->subject,
                        content: $emailTemplate->content,
                    );
                } catch (\Throwable $e) {
                    Log::error('Email sending failed apply jobs: ' . $e->getMessage());

                }

                LivewireAlert::title('Berhasil!')->position('center')
                    ->text('Berhasil mendaftar pekerjaan : ' . $this->job_opening['title'])
                    ->success()
                    ->withOptions([
                        Enums\Option::Timer->value => null,
                        'width' => '400px',
                        'background' => '#f0f0f0',
                        'customClass' => ['popup' => 'animate__animated animate__bounceIn'],
                        'allowOutsideClick' => false,
                    ])
                    ->withConfirmButton('Ok')
//                    ->withCancelButton('Cancel')
//                    ->withDenyButton('Delete')
                    ->onConfirm('gotoJobOpenings')
//                    ->onDeny('deleteFile', ['id' => $this->fileId])
//                    ->onDismiss('cancelAction', ['id' => $this->fileId])
                    ->show();

//                session()->flash('apply-jobs.saved', [
//                    'type' => 'success',
//                    'title' => 'Berhasil!',
//                    'text' => 'Berhasil mendaftar pekerjaan : ' . $this->job_opening['title'],
//                ]);
//                $this->redirect('/job-openings');

            } else {
//                $this->js('hideSwalLoading()');
//                usleep(500);
                LivewireAlert::title('Gagal!')->position('center')
                    ->text('Terjadi kegagalan saat mendaftar pekerjaan : ' . $this->job_opening['title'])
                    ->error()
                    ->withOptions([
                        Enums\Option::Timer->value => null,
                        'width' => '400px',
                        'background' => '#f0f0f0',
                        'customClass' => ['popup' => 'animate__animated animate__bounceIn'],
                        'allowOutsideClick' => false,
                    ])
                    ->withConfirmButton('Ok')
//                    ->withCancelButton('Cancel')
//                    ->withDenyButton('Delete')
                    ->onConfirm('gotoJobOpenings')
//                    ->onDeny('deleteFile', ['id' => $this->fileId])
//                    ->onDismiss('cancelAction', ['id' => $this->fileId])
                    ->show();

                //                session()->flash('apply-jobs.saved', [
//                    'type' => 'error',
//                    'title' => 'Gagal!',
//                    'text' => 'Terjadi kegagalan saat mendaftar pekerjaan : ' . $this->job_opening['title'],
//                ]);
//                $this->redirect('/job-openings');
            }
        }


    }

    public function gotoJobOpenings()
    {
        $this->redirect('/job-openings');
    }

    public function render(): View
    {
        return view('web::livewire.jobs.apply-jobs')->layout('web::components.layouts.app');
    }
}
