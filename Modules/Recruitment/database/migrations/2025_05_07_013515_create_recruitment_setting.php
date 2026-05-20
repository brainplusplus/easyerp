<?php

use Spatie\LaravelSettings\Migrations\SettingsMigration;

return new class extends SettingsMigration
{
    public function up(): void
    {
        $company = \App\Models\Resources\ResCompany::query()->first();
        $outgoingServer = \Modules\Email\Models\EmailOutgoingServer::query()->first();
        $emailTemplates = \Modules\Email\Models\EmailTemplate::query()->first();
        $this->migrator->add("Recruitment:{$company->id}.application_is_using_validation", true);
        $this->migrator->add("Recruitment:{$company->id}.application_identifier_column", "identity_no");
        $this->migrator->add("Recruitment:{$company->id}.application_identifier_time_value", 3);
        $this->migrator->add("Recruitment:{$company->id}.application_identifier_time_unit", "months");

        $this->migrator->add("Recruitment:{$company->id}.default_outgoing_server_id", $outgoingServer->id);
        $this->migrator->add("Recruitment:{$company->id}.default_outgoing_server_row", $outgoingServer->toArrayJson());
        $this->migrator->add("Recruitment:{$company->id}.default_email_template_id", $emailTemplates->id);
        $this->migrator->add("Recruitment:{$company->id}.default_email_template_row", $emailTemplates->toArrayJson());
    }
};
