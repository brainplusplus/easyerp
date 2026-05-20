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
use Modules\Inventory\Models\InvItemAlternative;
use Modules\Inventory\Models\InvLocation;
use Modules\Inventory\Models\InvWarehouse;

class InvLocationSeeder extends Seeder
{
    const MODULE_NAME = 'Inventory';
    const TABLE = 'inv_locations';
    const DATA_FILE_PATH = 'data/data_locations.json';
    const PARENT_DATA_FILE_PATH = 'data/data_branches.json';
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

        $company_id = $company->id;
        $company_json = json_encode($company->toArrayJson());

        $upsertData = self::buildLocations($rows, $company_id, $company_json);
//        dd($upsertData);
        DB::table(self::TABLE)->upsert(ArrayHelper::cleanUnknownAttributesFromTable($upsertData, self::TABLE), ['id'], ['name', 'updated_at']);
//


        //PARENT

        $parentWH = InvLocation::query()->where('company_id', $company->id)->where('name', 'WH')->first();

        $parentJsonPath = module_path(self::MODULE_NAME, "database/".self::PARENT_DATA_FILE_PATH);

        if (!File::exists($parentJsonPath)) {
            throw new \RuntimeException("File not found: " . $parentJsonPath);

        }

        $parentJsonData = File::get($parentJsonPath);
        $parentRows = json_decode($parentJsonData, true);

        if (is_null($parentRows)) {
            throw new \RuntimeException("Failed to decode JSON data.");

        }

        $upsertData = [];
        $batchSize = 100;


        $warehouses = InvWarehouse::all();
        $mapWarehouses = [];
        foreach($warehouses as $warehouse) {
            $mapWarehouses[$warehouse->code] = $warehouse;
        }

        foreach ($parentRows as $data) {
//            unset($data['id'], $data['skills'], $data['levels']);
            $warehouse = $mapWarehouses["WH-".$data['code']];
            $id = StringHelper::GenerateUUIDFromNamespaceAndString(self::TABLE,$company->id.$parentWH->complete_name . ' / ' . $data['name']);
            $upsertData[] = [...$data,
                'id' => $id,
                'type' => 'internal',
                'name' => $data['code'],
                'warehouse_id' => $warehouse->id,
                'warehouse_row' => json_encode($warehouse->toArrayJson()),
                'parent_id' => $parentWH->id,
                'parent_row' => json_encode($parentWH->toArrayJson()),
                'parent_path' => $parentWH->parent_path . '/' . $id,
                'complete_name' => $parentWH->complete_name . ' / ' . $data['code'],
                'company_id' => $company->id,
                'company_row' => json_encode($company->toArrayJson()),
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

    static function buildLocations(array $data, $companyId, $companyJson): array
    {
        // Index untuk memudahkan pencarian berdasarkan nama
        $indexByName = [];
        foreach ($data as $item) {
            $indexByName[$item['name']] = $item;
        }

        // Buffer untuk menyimpan hasil akhir
        $results = [];

        // Buffer untuk menyimpan data yang sudah diolah
        $processed = [];

        // Fungsi rekursif untuk membangun node beserta jalur parentnya
        $buildNode = function ($name, $type) use (&$buildNode, &$processed, &$indexByName, &$results, $companyId, $companyJson) {
            // Sudah diproses sebelumnya
            if (isset($processed[$name])) {
                return $processed[$name];
            }

            $node = $indexByName[$name];
            $uuid = StringHelper::GenerateUUIDFromNamespaceAndString(self::TABLE,$companyId.$name);

            // Jika memiliki parent, proses parent-nya dulu
            if (!empty($node['parent_id'])) {
                $parentName = $node['parent_id'];
                $parentData = $buildNode($parentName, $node['type']);

                $parent_id = $parentData['id'];
                $parent_path = $parentData['parent_path'] . '/' . $uuid;
                $complete_name = $parentData['complete_name'] . ' / ' . $name;

                $parentJson = [
                    'id' => $parent_id,
                    'name' => $parentName
                ];
            } else {
                // Root node (tidak memiliki parent)
                $parent_id = null;
                $parent_path = $uuid;
                $complete_name = $name;
                $parentJson = new \stdClass(); // empty object
            }

            $is_scrap_location = isset($node['is_scrap_location']) ? $node['is_scrap_location'] : false;

            $row = [
                'id' => $uuid,
                'name' => $name,
                'type' => $type,
                'is_scrap_location' => $is_scrap_location,
                'company_id' => $companyId,
                'company_row' => $companyJson,
                'parent_id' => $parent_id,
                'parent_row' => json_encode($parentJson),
                'parent_path' => $parent_path,
                'complete_name' => $complete_name
            ];

            $processed[$name] = $row;
            $results[] = $row;

            return $row;
        };

        // Bangun semua node
        foreach ($data as $item) {
            $buildNode($item['name'], $item['type']);
        }

        return $results;
    }

    public static function up(): void
    {
        $company = TenancyHelper::getCurrentCompany();
        self::seed($company);
    }
}
