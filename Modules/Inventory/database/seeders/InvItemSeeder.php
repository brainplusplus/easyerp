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
use Modules\Inventory\Models\InvItemAlternative;
use Modules\Inventory\Models\InvItemType;

class InvItemSeeder extends Seeder
{
    const MODULE_NAME = 'Inventory';
    const TABLE = 'inv_items';
    const DATA_FILE_PATH = 'data/data_items.json';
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
        ini_set("memory_limit",-1);
        $jsonPath = module_path(self::MODULE_NAME, "database/".self::DATA_FILE_PATH);

        if (!File::exists($jsonPath)) {
            throw new \RuntimeException("File not found: " . $jsonPath);

        }

        $jsonData = File::get($jsonPath);
        $rows = json_decode($jsonData, true);

        if (is_null($rows)) {
            throw new \RuntimeException("Failed to decode JSON data.");

        }

        $itemTypes = InvItemType::all();
        $mapItemTypes = [];
        foreach($itemTypes as $itemType) {
            $mapItemTypes[$itemType->code] = $itemType;
        }

        $itemAlternatives = InvItemAlternative::all();
        $mapItemAlternatives = [];
        foreach($itemAlternatives as $itemAlternative) {
            $mapItemAlternatives[$itemAlternative->code] = $itemAlternative;
        }

        $upsertData = [];
        $batchSize = 100;

        foreach ($rows as $data) {
            $type = $data['type'];
            $rn = $data['rn'];
            unset($data['type'], $data['rn']);
            $item_type = substr($type, 0, 1);
            $item_type = $mapItemTypes[$item_type.''];
            $item_alternative = substr($type, 1, 2);
            $item_alternative = $mapItemAlternatives[$item_alternative.''];
            $id = StringHelper::GenerateUUIDFromNamespaceAndString(self::TABLE,$company->id.$rn);
            $upsertData[] = [...$data,
                'id' => $id,
                'code' => $rn,
                'name' => $data['description'],
                'item_type_id' => $item_type->id,
                'item_type_row' => json_encode($item_type->toArrayJson()),
                'item_alternative_id' => $item_alternative->id,
                'item_alternative_row' => json_encode($item_alternative->toArrayJson()),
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

    public static function up(): void
    {
        $company = TenancyHelper::getCurrentCompany();
        self::seed($company);
    }
}
