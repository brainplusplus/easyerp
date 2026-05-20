<?php

namespace Modules\Inventory\Database\Seeders;
use App\Helpers\ArrayHelper;
use App\Helpers\StringHelper;
use App\Helpers\TenancyHelper;
use App\Models\Resources\ResBranch;
use App\Models\Resources\ResCompany;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Modules\Inventory\Models\InvWarehouse;

class InvWarehouseSeeder extends Seeder
{
    const MODULE_NAME = 'Inventory';
    const TABLE = 'inv_warehouses';
    const DATA_FILE_PATH = 'data/data_warehouses.json';
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function run(): void
    {
        self::up();
    }

    public static function seed($company){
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

        $branches = ResBranch::all();
        $mapBranches = [];
        foreach($branches as $branch) {
            $mapBranches[$branch->code] = $branch;
        }

        foreach ($rows as $data) {
//            unset($data['id'], $data['skills'], $data['levels']);
            $branchCode = str_replace("WH-", "", $data['code']);
            $branch = $mapBranches[$branchCode];
            $id = StringHelper::GenerateUUIDFromNamespaceAndString(self::TABLE,$company->id.$data['name']);
            $upsertData[] = [...$data,
                'id' => $id,
                'company_id' => $company->id,
                'company_row' => json_encode($company->toArrayJson()),
                'branch_id' => $branch->id,
                'branch_row' => json_encode($branch->toArrayJson()),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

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
