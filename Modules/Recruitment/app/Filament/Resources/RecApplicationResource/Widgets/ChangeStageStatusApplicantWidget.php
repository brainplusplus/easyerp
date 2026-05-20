<?php

namespace Modules\Recruitment\Filament\Resources\RecApplicationResource\Widgets;

use App\Filament\Forms;
use App\Helpers\FilamentComponentHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResUser;
use Filament\Forms\Components\ViewField;
use Filament\Widgets\Widget;
use FilamentTiptapEditor\Enums\TiptapOutput;
use FilamentTiptapEditor\TiptapEditor;
use Modules\Email\Models\EmailTemplate;
use Modules\Recruitment\Models\RecApplication;
use Modules\Recruitment\Models\RecStage;
use Modules\Recruitment\Models\RecStageStatus;

class ChangeStageStatusApplicantWidget extends Widget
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
            ...FilamentComponentHelper::generateSelectJsonForms(
                field: 'stage', label: 'Stage', model: TenancyHelper::addWhereCurrentCompany(RecStage::class), model_label: 'name',
//                value: $stage_id
            ),
            ...FilamentComponentHelper::generateSelectJsonForms(
                field: 'stage_status', label: 'Status', model: TenancyHelper::addWhereCurrentCompany(RecStageStatus::class), model_label: 'name',
//                    value: $status_id
            ),
            Forms\Components\Textarea::make('reason')
                ->hidden(function ($state, $get) {
                    $stage_status_id = $get('stage_status_id');
                    $stage_status = RecStageStatus::find($stage_status_id);
                    if ($stage_status == null) return false;
                    return !$stage_status->is_need_reason;
                })
                ->afterStateHydrated(function ($component, $state, $get) {
                    $stage_status_id = $get('stage_status_id');
                    $stage_status = RecStageStatus::find($stage_status_id);
                    if ($stage_status == null) return;
                    $component->hidden = !$stage_status->is_need_reason;
                })
            ,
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

