<?php

namespace Database\Seeders;
use App\Helpers\ArrayHelper;
use App\Helpers\StringHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class ResSequenceNumberSeeder extends Seeder
{
    const TABLE = 'res_sequence_numbers';
    const DATA_FILE_PATH = 'data/data_sequence_numbers.json';
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function run(): void
    {
        self::up();
    }

    public static function up(): void
    {
        $jsonPath = database_path(self::DATA_FILE_PATH);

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

        $mapDuplicated = [];
        $listDuplicated = [];

        foreach ($rows as $data) {

            if(!isset($mapDuplicated[$data['code']])) {
                $mapDuplicated[$data['code']] = true;
            }else{
                $listDuplicated[$data['code']] = $data['code'];
            }
            $id = StringHelper::GenerateUUIDFromNamespaceAndString(self::TABLE,$data['name']);

            $rowData = [...$data,
                'id' => $id,
                'group_rows' => json_encode($data['group_rows']),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
            $rowData['module_row'] = json_encode($rowData['module_row'], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );
            $upsertData[] = $rowData;
            // When the batch size is reached, perform the upsert and reset the array
            if (count($upsertData) >= $batchSize) {
                DB::table(self::TABLE)->upsert(ArrayHelper::cleanUnknownAttributesFromTable($upsertData, self::TABLE), ['code'], ['name', 'updated_at']);
                $upsertData = []; // Reset the array for the next batch
            }
        }

        // Perform upsert for any remaining data
        if (!empty($upsertData)) {
            print_r($listDuplicated);
            DB::table(self::TABLE)->upsert(ArrayHelper::cleanUnknownAttributesFromTable($upsertData, self::TABLE), ['code'], ['name', 'updated_at']);
        }
    }
}
