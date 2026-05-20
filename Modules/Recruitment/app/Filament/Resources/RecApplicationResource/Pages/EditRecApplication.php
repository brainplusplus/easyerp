<?php

namespace Modules\Recruitment\Filament\Resources\RecApplicationResource\Pages;
use App\Filament\Forms;
use App\Helpers\EmailHelper;
use App\Helpers\StringHelper;
use App\Helpers\TenancyHelper;
use App\Models\InternalResources\Modules\IrDocument;
use App\Models\JobCategory;
use App\Models\Resources\ResCompany;
use App\Models\Resources\ResUser;
use App\Models\Stage;
use App\Models\User;
use Carbon\Carbon;
use Filament\Forms\Components\ViewField;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\Livewire;
use Modules\Email\Models\EmailOutgoingServer;
use Modules\Email\Models\EmailTemplate;
use Modules\HumanResource\Models\HrEmployee;
use Modules\HumanResource\Models\HrJob;
use Modules\Recruitment\Filament\Resources\RecApplicationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Modules\Recruitment\Models\RecApplication;
use Modules\Recruitment\Models\RecStage;
use Modules\Recruitment\Models\RecStageStatus;
use Modules\Recruitment\Settings\RecruitmentSetting;

class EditRecApplication extends EditRecord
{
    protected static string $resource = RecApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            $this->transferToEmployeeAction(),
            $this->changeStageStatusAction(),
        ];
    }

    public function form(Form $form): Form
    {
//        dd($this->record->job_row);
        return $form
            ->schema([
                ViewField::make('job_detail')
                    ->label('Preview Job Detail')
                    ->view('filament.forms.components.preview-detail-table',
                        [
                            'data' => [
                                'Created At' => $this->record->created_at ?? "-",
                                'Name' => $this->record->name ?? "-",
                                'Phone' => $this->record->phone ?? "-",
                                'Email' => $this->record->email ?? "-",
                                'Stage' => $this->record->stage_row['name'] ?? "-",
                                'Status' => $this->record->stage_status_row['name'] ?? "-",
                                'Reason' => $this->record->reason ?? "-",
                                'Nama Pekerjaan' => $this->record->job_opening_row['title'],
//                                'Kategori Pekerjaan' => $this->record->job_row['job_category']['name'],
                                'Lokasi Pekerjaan' => $this->record->job_opening_row['location_row']['name'],
                                'Jenis Pekerjaan' => $this->record->job_opening_row['working_type_row']['name'],
                                'Kontrak Pekerjaan' => $this->record->job_opening_row['employment_type_row']['name'],
                            ]
                        ]),
                Forms\Components\Tabs::make('tabs')->tabs([

                    Forms\Components\Tabs\Tab::make('Personal Information')
                        ->schema(RecApplicationResource::getPersonalInfoFormSchema(false))->columns(4),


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
                    Forms\Components\Tabs\Tab::make('Pendidikan dan Ketrampilan')
                        ->schema(RecApplicationResource::getEducationAndSkillsFormSchema(false))
                        ->columns(1),
//
                    Forms\Components\Tabs\Tab::make('Documents')
                      ->schema(RecApplicationResource::getRepeaterDocumentsFormSchema($this->record->documents, true))
                        ->columns(3),
                ])->columnSpanFull()
            ]);
    }

    public function changeStageStatusAction()
    {
        $record = $this->record;
        return \Filament\Actions\EditAction::make('Change Stage')
            ->label('Edit Stage & Status')
            ->record($this->record)
            ->model(RecApplication::class)
            ->form(RecApplicationResource\Widgets\ChangeStageStatusApplicantWidget::getDefaultFormSchema($this->record))
            ->action(function (array $data, Component $livewire) use($record): bool  {
//                    $json = json_encode($data);
//                    Notification::make()
//                        ->title($json)
//                        ->danger()
//                        ->send();
                $user = ResUser::find(auth()->id());
                $beforeStage = "";
                if(!empty($this->record->stage_id)){
                    $beforeStageRecord = RecStage::find($this->record->stage_id);
                    $beforeStage = $beforeStageRecord->name;
                }
                $stage = RecStage::find($data['stage_id']);

                $beforeStageStatus = "";
                if(!empty($this->record->stage_status_id)){
                    $beforeStageStatusRecord = RecStageStatus::find($this->record->stage_status_id);
                    $beforeStageStatus = $beforeStageStatusRecord->name;
                }
                $stageStatus = RecStageStatus::find($data['stage_status_id']);

                if(empty($this->record->start_processed_by)) {
                    $this->record->start_processed_by = $user->name.'('.$user->email.')';
                    $this->record->start_processed_at = Carbon::now();
                }
                $process_action = [
                    'module_name' => 'Recruitment',
                    'table_name' => 'rec_applications',
                    'source_name' => 'applications',
                    'type' => 'change_stage_and_status',
                    'action' => "Change Stage & Status",
                    'comment' => $data['comment'],
                    'data' => [
                        'before' => ['stage' => $beforeStage,'status' => $beforeStageStatus],
                        'value'  => ['stage' => $stage->name,'status' => $stageStatus->name],
                    ],
                    'created_name' => $user->name.'('.$user->email.')',
                    'created_by' => $user->id,
                    'created_at' => Carbon::now(),
                ];

                if(!empty($data['reason'])) {
                    $this->record->reason = $data['reason'];
                }
                $this->record->stage_id = $data['stage_id'];
                $this->record->stage_row = $data['stage_row'];
                $this->record->stage_status_id = $data['stage_status_id'];
                $this->record->stage_status_row = $data['stage_status_row'];
                $this->record->last_processed_by = $user->name.'('.$user->email.')';
                $this->record->last_processed_at = Carbon::now();
                $result =  $this->record->update($this->record->toArray());
                if($result) {
                    $this->record->histories()->create($process_action);
                    $this->dispatch('$refresh');
                    $this->dispatch('refresh');
                    Notification::make()
                        ->title('Success Change Stage & Status')
                        ->success()
                        ->send();
                    try {
                        if($data['is_send_email']) {
                            $recruitmentSetting = app(RecruitmentSetting::class);
                            $company = TenancyHelper::getCurrentCompany();                            $outgoingServerId = $recruitmentSetting->default_outgoing_server_id;
                            $outgoingServer = EmailOutgoingServer::find($outgoingServerId);
                            $emailTemplateId = $data['email_template_id'];
                            $emailTemplate = EmailTemplate::find($emailTemplateId);
                            EmailHelper::sendEmail(
                                messageable: $record,
                                typeable: $outgoingServer,
                                template: $emailTemplate,
                                to: $record->email,
                                cc: $data['cc'],
                                bcc: $data['bcc'],
                                replyTo: $data['reply_to'],
                                data: [
                                    'object' => [
                                        'user' => $user->toArray(),
                                        'company' => $company->toArray(),
                                        'application' => $record->toArray(),
                                    ]
                                ],
                                subject: $data['subject'],
                                content: $data['content'],
                            );
                            Notification::make()
                                ->title('Success Send e-mail')
                                ->success()
                                ->send();
                        }
                    } catch (\Throwable $e) {
                        Log::error('Email sending failed apply jobs: ' . $e->getMessage());
                        Notification::make()
                            ->title('Failed Send e-mail: ' . $e->getMessage())
                            ->danger()
                            ->send();
                    }
                }
                return $result;
            });
    }

    public function transferToEmployeeAction()
    {
        $record = $this->record;
//        dd($record->stage_row['is_hired'], $record->stage_status_row['is_accepted']);

        return \Filament\Actions\EditAction::make('Transfer To Employee')
            ->label('Transfer To Employee')
            ->tooltip('You can transfer this application to employee if this application is hired and accepted')
            ->disabled(function() use($record) {
                return !($record->stage_row['is_hired'] && $record->stage_status_row['is_accepted']);
            })
            ->requiresConfirmation(HrEmployee::query()->where('rec_application_id', $this->record->id)->first() !== null)
            ->modalHeading(fn ($record) => HrEmployee::query()->where('rec_application_id', $this->record->id)->first() === null ? 'Transfer To Employee' : 'Data Empoyee already exists!')
            ->modalDescription(fn ($record) => HrEmployee::query()->where('rec_application_id', $this->record->id)->first() === null ? 'Please fill the form below' : "Data on employee will override : {$record->name}")
            ->modalSubmitActionLabel(fn ($record) => HrEmployee::query()->where('rec_application_id', $this->record->id)->first() === null ? 'Transfer To Employee' : 'Override Data Employee')
            ->record($this->record)
            ->model(RecApplication::class)
            ->form(RecApplicationResource\Widgets\TransferApplicantToEmployeeWidget::getDefaultFormSchema($this->record))
            ->action(function (array $data, Component $livewire) use($record): bool  {
//                dd($this->record->documents()->get());
                $user = ResUser::find(auth()->id());

                $process_action = [
                    'module_name' => 'Recruitment',
                    'table_name' => 'rec_applications',
                    'source_name' => 'applications',
                    'type' => 'transfer_to_employee',
                    'action' => "Transfer to Employee",
                    'comment' => $data['comment'],
                    'data' => [
                        'before' => ['stage' => $this->record->stage_row['name'],'status' => 'Applicant'],
                        'value'  => ['stage' => $this->record->stage_row['name'],'status' => 'Employee'],
                    ],
                    'created_name' => $user->name.'('.$user->email.')',
                    'created_by' => $user->id,
                    'created_at' => Carbon::now(),
                ];


                $this->record->last_processed_by = $user->name.'('.$user->email.')';
                $this->record->last_processed_at = Carbon::now();
                $result =  $this->record->update($this->record->toArray());

                $dataEmployee = $this->record->toArray();
                unset($dataEmployee['id']);
                $dataEmployee = array_merge($dataEmployee, $data);
                $dataEmployee['work_phone'] = $dataEmployee['phone'];
                $dataEmployee['work_email'] = $dataEmployee['email'];
                $dataEmployee['work_mobile'] = $dataEmployee['mobile'];
                $dataEmployee['rec_application_id'] = $this->record->id;
                $dataEmployee['id'] = StringHelper::GenerateUUIDFromNamespaceAndString((new HrEmployee())->getTable(), $dataEmployee['rec_application_id']);
                $employee = HrEmployee::query()->where('rec_application_id', $this->record->id)->first();
                if($employee) {
                    $employee->update($dataEmployee);
                }else{
                    $employee = HrEmployee::create($dataEmployee);
                }
                if($result && $employee) {
                    foreach ($this->record->documents()->get() as $doc) {
                        $document = $doc->toArray();
                        $document['module_name'] = 'HumanResource';
                        $document['table_name'] = 'hr_employees';
                        $document['source_name'] = 'application'; // bisa diganti sesuai konteks
                        $doc_id = StringHelper::GenerateUUIDFromNamespaceAndString((new IrDocument())->getTable(), $employee->id.'-'.$document['file_url']);
                        unset($document['documentable_id'], $document['documentable_type']);
                        $document['id'] = $doc_id;
                        $ir_document = IrDocument::find($doc_id);
                        if(!$ir_document) {
                            $employee->documents()->create($document);
                        }
                    }
                    $this->record->histories()->create($process_action);
                    $this->dispatch('$refresh');
                    $this->dispatch('refresh');
                    Notification::make()
                        ->title('Success Transfer to Employee')
                        ->success()
                        ->send();
                    try {
                        if($data['is_send_email']) {
                            $recruitmentSetting = app(RecruitmentSetting::class);
                            $company = TenancyHelper::getCurrentCompany();                            $outgoingServerId = $recruitmentSetting->default_outgoing_server_id;
                            $outgoingServer = EmailOutgoingServer::find($outgoingServerId);
                            $emailTemplateId = $data['email_template_id'];
                            $emailTemplate = EmailTemplate::find($emailTemplateId);
                            EmailHelper::sendEmail(
                                messageable: $record,
                                typeable: $outgoingServer,
                                template: $emailTemplate,
                                to: $record->email,
                                cc: $data['cc'],
                                bcc: $data['bcc'],
                                replyTo: $data['reply_to'],
                                data: [
                                    'object' => [
                                        'user' => $user->toArray(),
                                        'company' => $company->toArray(),
                                        'application' => $record->toArray(),
                                    ]
                                ],
                                subject: $data['subject'],
                                content: $data['content'],
                            );
                            Notification::make()
                                ->title('Success Send e-mail')
                                ->success()
                                ->send();
                        }
                    } catch (\Throwable $e) {
                        Log::error('Email sending failed apply jobs: ' . $e->getMessage());
                        Notification::make()
                            ->title('Failed Send e-mail: ' . $e->getMessage())
                            ->danger()
                            ->send();
                    }
                }
                return $result;
            });
    }
}
