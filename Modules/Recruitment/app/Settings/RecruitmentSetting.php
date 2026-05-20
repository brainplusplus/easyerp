<?php

namespace Modules\Recruitment\Settings;

use App\Filament\Forms\Components\Repeater;
use App\Filament\Forms\Components\Select;
use App\Filament\Forms\Components\TextInput;
use App\Helpers\FilamentComponentHelper;
use App\Helpers\TenancyHelper;
use Filament\Forms\Form;
use Illuminate\Support\Facades\Schema;
use Modules\Email\Models\EmailOutgoingServer;
use Modules\HumanResource\Models\HrDepartment;
use Spatie\LaravelSettings\Settings;

class RecruitmentSetting extends Settings
{

    public ?string $application_identifier_column = null;
    public ?string $default_outgoing_server_id = null;
    public ?array $default_outgoing_server_row = null;
    public ?string $default_email_template_id = null;
    public ?array $default_email_template_row = null;
    public ?bool $application_is_using_validation = null;
    public ?int $application_identifier_time_value = null;
    public ?string $application_identifier_time_unit = null;


    public static function group(): string
    {
        $company = TenancyHelper::getCurrentCompany();
        return "Recruitment:{$company->id}";
    }
}
