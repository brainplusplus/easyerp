<?php

namespace Database\Seeders;

use App\Helpers\EmailHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResCompany;
use App\Models\Resources\ResUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;
use Modules\Email\Models\EmailOutgoingServer;
use Modules\Email\Models\EmailTemplate;
use Modules\Recruitment\Models\RecApplication;
use Modules\Recruitment\Settings\RecruitmentSetting;

class EmailTestSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        try {
            $recruitmentSetting = app(RecruitmentSetting::class);
            $record = RecApplication::query()->first();
            if(!$record) $record = new RecApplication();
            $company = TenancyHelper::getCurrentCompany();
            $outgoingServerId = $recruitmentSetting->default_outgoing_server_id;
            $outgoingServer = EmailOutgoingServer::find($outgoingServerId);
//            dd($outgoingServer);
            $emailTemplateId = $recruitmentSetting->default_email_template_id;
            $emailTemplate = EmailTemplate::find($emailTemplateId);
            EmailHelper::sendEmail(
                messageable: $record,
                typeable: $outgoingServer,
                template: $emailTemplate,
                cc: 'teespring.mastery@gmail.com',
                to: 'akhmad.mib@gmail.com',
                data: [
                    'object' => [
                        'company' => $company->toArrayJson(),
                        'application' => $record->toArrayJson(),
                    ]
                ],
                subject: $emailTemplate->subject,
                content: $emailTemplate->content,
            );
            echo 'success';
        } catch (\Throwable $e) {
            Log::error('Email sending failed apply jobs: ' . $e->getMessage());
            echo $e->getMessage();
        }
    }
}
