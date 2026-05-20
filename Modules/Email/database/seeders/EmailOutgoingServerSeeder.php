<?php

namespace Modules\Email\Database\Seeders;
use App\Helpers\ArrayHelper;
use App\Helpers\CryptoHelper;
use App\Helpers\StringHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResCompany;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class EmailOutgoingServerSeeder extends Seeder
{
    const MODULE_NAME = 'Email';
    const TABLE = 'email_outgoing_servers';
    const DATA_FILE_PATH = 'data/data_email_templates.json';
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function run(): void
    {
        self::up();
    }

    public static function seed($company): void{
        $upsertData = [];
        $row = [
            'id' => StringHelper::GenerateUUIDFromNamespaceAndString(self::TABLE,$company->id.env('MAIL_FROM_ADDRESS')),
            'company_id' => $company->id,
            'company_row' => json_encode($company->toArrayJson()),
            'name' => env('MAIL_FROM_ADDRESS'),
            'smtp_host' => env('MAIL_HOST'),
            'smtp_port' => env('MAIL_PORT'),
            'smtp_user' => env('MAIL_USERNAME'),
            'smtp_pass' => CryptoHelper::encrypt(env('MAIL_PASSWORD')),
            'smtp_encryption' => env('MAIL_ENCRYPTION'),
            'smtp_authentication' => 'username',
        ];
        $upsertData[] = $row;
        DB::table(self::TABLE)->upsert(ArrayHelper::cleanUnknownAttributesFromTable($upsertData, self::TABLE), ['id'], ['name', 'updated_at']);

    }
    public static function up(): void
    {
        $company = TenancyHelper::getCurrentCompany();
        self::seed($company);
    }
}
