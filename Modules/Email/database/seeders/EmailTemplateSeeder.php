<?php

namespace Modules\Email\Database\Seeders;
use App\Helpers\ArrayHelper;
use App\Helpers\StringHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResCompany;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class EmailTemplateSeeder extends Seeder
{
    const MODULE_NAME = 'Email';
    const TABLE = 'email_templates';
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
        $jsonPath = module_path(self::MODULE_NAME, "database/".self::DATA_FILE_PATH);

        if (!File::exists($jsonPath)) {
            throw new \RuntimeException("File not found: " . $jsonPath);

        }

        $jsonData = File::get($jsonPath);
        $rows = json_decode($jsonData, true);

        if (is_null($rows)) {
            throw new \RuntimeException("Failed to decode JSON data.");

        }
        $upsertData = [];
        $batchSize = 100;
        $lang = 'id';
        foreach ($rows as $data) {
//            unset($data['id'], $data['skills'], $data['levels']);
            $id = StringHelper::GenerateUUIDFromNamespaceAndString(self::TABLE,$company->id.$data['name'][$lang]);
            $row = [...$data,
                'id' => $id,
                'company_id' => $company->id,
                'company_row' => json_encode($company->toArrayJson()),
                'name' => $data['name'][$lang],
                'subject' => $data['subject'][$lang],
                'content' => $data['content'][$lang],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
            unset($data['name'], $data['subject'], $data['content']);
            $upsertData[] = $row;
            // When the batch size is reached, perform the upsert and reset the array
            if (count($upsertData) >= $batchSize) {
                DB::table(self::TABLE)->upsert(ArrayHelper::cleanUnknownAttributesFromTable($upsertData, self::TABLE), ['id'], ['name', 'updated_at']);
                $upsertData = []; // Reset the array for the next batch
            }
        }

        // Perform upsert for any remaining data
        if (!empty($upsertData)) {
            DB::table(self::TABLE)->upsert(ArrayHelper::cleanUnknownAttributesFromTable($upsertData, self::TABLE), ['id'], ['name', 'updated_at']);
        }
    }
    public static function up(): void
    {
        $company = TenancyHelper::getCurrentCompany();
        self::seed($company);
    }
}
