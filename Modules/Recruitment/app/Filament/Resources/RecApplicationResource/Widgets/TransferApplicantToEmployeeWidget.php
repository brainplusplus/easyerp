<?php

namespace Modules\Recruitment\Filament\Resources\RecApplicationResource\Widgets;

use App\Filament\Forms;
use App\Helpers\FilamentComponentHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResBranch;
use App\Models\Resources\ResCompany;
use App\Models\Resources\ResLocation;
use App\Models\Resources\ResTimezone;
use App\Models\Resources\ResUser;
use Filament\Forms\Components\ViewField;
use Filament\Widgets\Widget;
use FilamentTiptapEditor\Enums\TiptapOutput;
use FilamentTiptapEditor\TiptapEditor;
use Modules\Email\Models\EmailTemplate;
use Modules\HumanResource\Models\HrDepartment;
use Modules\HumanResource\Models\HrEmployee;
use Modules\HumanResource\Models\HrEmployeeGrade;
use Modules\HumanResource\Models\HrEmploymentType;
use Modules\HumanResource\Models\HrJob;
use Modules\Recruitment\Models\RecApplication;
use Modules\Recruitment\Models\RecStage;
use Modules\Recruitment\Models\RecStageStatus;

class TransferApplicantToEmployeeWidget extends Widget
{
    protected static string $model = RecApplication::class;

    protected static int $maxDepth = 2;

    protected function getFormSchema(): array
    {
        return static::getDefaultFormSchema();
    }

    public static function getDefaultFormSchema($record): array
    {
        return [
            ViewField::make('job_detail')
                ->label('Preview Job Detail')
                ->view('filament.forms.components.preview-detail-table',
                    [
                        'data' => [
                            'Created At' => $record->created_at ?? "-",
                            'Name' => $record->name ?? "-",
                            'Stage' => $record->stage_row['name'] ?? "-",
                            'Status' => $record->stage_status_row['name'] ?? "-",
                            'Nama Pekerjaan' => $record->job_opening_row['title'],
                        ]
                    ]),
            Forms\Components\DatePicker::make('date_start_contract')->required(),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'company', label: 'Company', model: TenancyHelper::addWhereCurrentCompany(ResCompany::class, 'id'), model_label: 'name', is_required: true),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'branch', label: 'Site', model: TenancyHelper::addWhereCurrentCompany(ResBranch::class), model_label: 'name', is_required: true),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'location', label: 'Location', model: TenancyHelper::addWhereCurrentCompany(ResLocation::class), model_label: 'name'),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'department', label: 'Department', model: TenancyHelper::addWhereCurrentCompany(HrDepartment::class), model_label: 'name', is_required: true),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'job', label: 'Job', model: TenancyHelper::addWhereCurrentCompany(HrJob::class), model_label: 'name', is_required: true),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'employment_type', label: 'Employment Type', model: TenancyHelper::addWhereCurrentCompany(HrEmploymentType::class), model_label: 'name'),
            ...FilamentComponentHelper::generateSelectJsonForms(field: 'grade', label: 'Grade', model: TenancyHelper::addWhereCurrentCompany(HrEmployeeGrade::class), model_label: 'name'),
            Forms\Components\Textarea::make('comment'),
            Forms\Components\Toggle::make('is_send_email')->reactive()->default(false),
            Forms\Components\Fieldset::make('Send Email')->schema([
                ...FilamentComponentHelper::generateSelectJsonForms(
                    field: 'email_template', label: 'Email Template',
                    model: TenancyHelper::addWhereCurrentCompany(EmailTemplate::class), model_label: 'name',
                    addWhere: function ($query) {
                        return $query->where('module_name', 'Recruitment');
                    },
                    callbackAfterStateUpdated: function ($state, $set) {
                        $email_template = EmailTemplate::find($state);
                        if ($email_template) {
                            $set('subject', $email_template->subject);
                            $set('content', $email_template->content);
                        }
                    }
                ),
                Forms\Components\TextInput::make('subject')
                    ->required(function ($state, $get) {
                        $is_send_email = $get('is_send_email');
                        return $is_send_email;
                    })
                ,
                TiptapEditor::make('content')
                    ->output(TiptapOutput::Html) // optional, change the format for saved data, default is html
                    ->maxContentWidth('5xl')
                    ->columnSpanFull()
                    ->required(function ($state, $get) {
                        $is_send_email = $get('is_send_email');
                        return $is_send_email;
                    })
                    ->extraInputAttributes(['style' => 'min-height: 12rem;']),
                Forms\Components\TextInput::make('cc'),
                Forms\Components\TextInput::make('bcc'),
                Forms\Components\TextInput::make('reply_to')
            ])->reactive()
                ->hidden(function ($state, $get) {
                    $is_send_email = $get('is_send_email');
                    return !$is_send_email;
                })
                ->afterStateHydrated(function ($component, $state, $get) {
                    $is_send_email = $get('is_send_email');
                    return !$is_send_email;
                }),
        ];
    }

}

