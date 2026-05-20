<?php

namespace Modules\HumanResource\Filament\Resources\HrEmployeeResource\Actions;

use App\Filament\Actions\ImportExcelAction;
use App\Models\Resources\ResBranch;
use Carbon\Carbon;
use Modules\HumanResource\Models\HrDegree;
use Modules\HumanResource\Models\HrEmployee;
use Modules\HumanResource\Models\HrEmploymentType;
use Modules\HumanResource\Models\HrJob;
use Modules\HumanResource\Models\HrMaritalStatus;
use Modules\HumanResource\Models\HrReligion;

class HrEmployeeImportExcelAction extends ImportExcelAction
{
    protected function getModelClass(): string
    {
        return HrEmployee::class;
    }

    protected function getColumnMappings(): array
    {
        /*
         * EMAIL
         * INFO LOKER	RAK

         */
        return [
            'code' => [
                'type' => 'text',
                'label' => 'NRP',
                'is_required' => true
            ],
            'name' => [
                'type' => 'text',
                'label' => 'Nama',
                'is_required' => true
            ],
            'job' => [
                'type' => 'select',
                'label' => 'Job',
                'options' => HrJob::class,
                'is_required' => true
            ],
            'religion' => [
                'type' => 'select',
                'label' => 'Religion',
                'options' => HrReligion::class,
                'is_required' => true
            ],
            'gender' => [
                'type' => 'enum',
                'label' => 'Gender',
                'options' => [['male', 'Laki-laki'], ['female', 'Perempuan']],
                'custom_default' => true
            ],
            'birth_place' => [
                'type' => 'text',
                'label' => 'Birth Place',
                'is_required' => true
            ],
            'birth_date' => [
                'type' => 'date',
                'label' => 'Birth Date',
                'default' => Carbon::now(),
                'custom_default' => true
            ],
            'current_address' => [
                'type' => 'text',
                'label' => 'Current Address',
                'is_required' => true
            ],
            'permanent_address' => [
                'type' => 'text',
                'label' => 'Permanent Address',
                'is_required' => true
            ],
            'marital_status' => [
                'type' => 'select',
                'label' => 'Marital Status',
                'options' => HrMaritalStatus::class,
                'is_required' => true
            ],
            'degree' => [
                'type' => 'select',
                'label' => 'Degree/Education',
                'options' => HrDegree::class,
                'is_required' => true
            ],
            'date_start_contract' => [
                'type' => 'date',
                'label' => 'TMK',
                'default' => Carbon::now(),
                'custom_default' => true
            ],
            'employment_type' => [
                'type' => 'select',
                'label' => 'Employment Type',
                'options' => HrEmploymentType::class,
                'is_required' => true
            ],
            'branch' => [
                'type' => 'select',
                'label' => 'Branch/POH',
                'options' => ResBranch::class,
                'is_required' => true
            ],
            'identity_no' => [
                'type' => 'text',
                'label' => 'Identity No/KTP',
                'is_required' => true
            ],
            'family_card_no' => [
                'type' => 'text',
                'label' => 'Family Card No/KK',
                'is_required' => true
            ],
            'bank_account_no' => [
                'type' => 'text',
                'label' => 'Bank Account No',
                'is_required' => true
            ],
            'npwp_no' => [
                'type' => 'text',
                'label' => 'NPWP No',
                'is_required' => true
            ],
            'bpjs_tk_no' => [
                'type' => 'text',
                'label' => 'BPJS TK No',
                'is_required' => true
            ],
            'bpjs_health_no' => [
                'type' => 'text',
                'label' => 'BPJS KES No',
                'is_required' => true
            ],
            'phone' => [
                'type' => 'text',
                'label' => 'Phone',
                'is_required' => true
            ],
            'emergency_name' => [
                'type' => 'text',
                'label' => 'Emergency Name',
                'is_required' => true
            ],
            'emergency_phone' => [
                'type' => 'text',
                'label' => 'Emergency Phone',
                'is_required' => true
            ],
            'emergency_relation' => [
                'type' => 'text',
                'label' => 'Emergency Relation',
                'is_required' => true
            ],
            'email' => [
                'type' => 'text',
                'label' => 'Email',
                'is_required' => true
            ],
            'source_job_info' => [
                'type' => 'text',
                'label' => 'Source Job Info/Info Loker',
                'is_required' => true
            ],
            'rack' => [
                'type' => 'text',
                'label' => 'Rack/Rak',
                'is_required' => true
            ],
        ];
    }
}
