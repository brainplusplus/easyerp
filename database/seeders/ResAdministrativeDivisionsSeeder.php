<?php

namespace Database\Seeders;
use App\Helpers\ArrayHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class ResAdministrativeDivisionsSeeder extends Seeder
{
    const TABLE = 'res_administrative_divisions';
    const DATA_FILE_PATH = 'data/data_administrative_divisions.json';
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

            if(empty($mapDuplicated[$data['code']])) {
                $mapDuplicated[$data['code']] = $data['code'];
            }else{
                $mapDuplicated[$data['code']] = $data['code'];
                $listDuplicated[$data['code']] = $data['code'];
            }


            $upsertData[] = [...$data,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];

            // When the batch size is reached, perform the upsert and reset the array
            if (count($upsertData) >= $batchSize) {
                DB::table(self::TABLE)->upsert(ArrayHelper::cleanUnknownAttributesFromTable($upsertData,self::TABLE), ['code'], ['name', 'updated_at']);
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
