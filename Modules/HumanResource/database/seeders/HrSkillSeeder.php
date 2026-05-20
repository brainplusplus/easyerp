<?php

namespace Modules\HumanResource\Database\Seeders;
use App\Helpers\ArrayHelper;
use App\Helpers\StringHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResCompany;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Modules\HumanResource\Models\HrSkillType;

class HrSkillSeeder extends Seeder
{
    const MODULE_NAME = 'HumanResource';
    const PARENT_TABLE = 'hr_skill_types';
    const TABLE = 'hr_skills';
    const DATA_FILE_PATH = 'data/data_skills.json';
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function run(): void
    {
        self::up();
    }

    public static function seed($company)
    {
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

        $skillTypes = HrSkillType::all();
        $mapSkillTypes = [];
        foreach($skillTypes as $skillType) {
            $id = StringHelper::GenerateUUIDFromNamespaceAndString(self::PARENT_TABLE,$company->id.$skillType->name);
            $mapSkillTypes[$id] = $skillType;
        }

        foreach ($rows as $data) {
            $parentId = StringHelper::GenerateUUIDFromNamespaceAndString(self::PARENT_TABLE,$company->id.$data['name']);
            foreach ($data['skills'] as $childRows) {
                unset($childRows['id']);
                $id = StringHelper::GenerateUUIDFromNamespaceAndString(self::TABLE,$company->id.$parentId.$childRows['name']);
                $upsertData[] = [...$childRows,
                    'id' => $id,
                    'company_id' => $company->id,
                    'company_row' => json_encode($company->toArrayJson()),
                    'skill_type_id' => $parentId,
                    'skill_type_row' => json_encode($mapSkillTypes[$parentId]->toArrayJson()),
                    'description' => $childRows['name'],
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ];

                // When the batch size is reached, perform the upsert and reset the array
                if (count($upsertData) >= $batchSize) {
                    DB::table(self::TABLE)->upsert(ArrayHelper::cleanUnknownAttributesFromTable($upsertData, self::TABLE), ['id'], ['name', 'updated_at']);
                    $upsertData = []; // Reset the array for the next batch
                }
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
