<?php

namespace Modules\Inventory\Database\Seeders;
use App\Helpers\ArrayHelper;
use App\Helpers\StringHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResCompany;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Modules\HumanResource\Models\HrDepartment;
use Modules\HumanResource\Models\HrSkillType;
use Modules\Inventory\Models\InvUomCategory;

class InvUomSeeder extends Seeder
{
    const MODULE_NAME = 'Inventory';
    const TABLE = 'inv_uoms';
    const DATA_FILE_PATH = 'data/data_uoms.json';
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function run(): void
    {
        self::up();
    }

    public static function seed($company) {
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

        $uomCategories = InvUomCategory::all();
        $mapUomCategories = [];
        foreach($uomCategories as $uomCategory) {
            $mapUomCategories[$uomCategory->name] = $uomCategory;
        }

        foreach ($rows as $data) {
//            unset($data['id'], $data['skills'], $data['levels']);
            $id = StringHelper::GenerateUUIDFromNamespaceAndString(self::TABLE,$company->id.$data['name']);
            $uomCategory = $mapUomCategories[$data['uom_category']] ?? null;
            $row = [...$data,
                'id' => $id,
                'company_id' => $company->id,
                'company_row' => json_encode($company->toArrayJson()),
                'uom_category_id' => $uomCategory->id,
                'uom_category_row' => json_encode($uomCategory->toArrayJson()),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
            unset($row['uom_category']);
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
