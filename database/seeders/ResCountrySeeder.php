<?php

namespace Database\Seeders;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class ResCountrySeeder extends Seeder
{
    const TABLE = 'res_countries';
    const DATA_FILE_PATH = 'data/data_countries.json';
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

            $rowData = [...$data,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
            $rowData['currency_row'] = json_encode($rowData['currency_row'], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );
            $rowData['timezone_ids'] = json_encode($rowData['timezone_ids'], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );
            $rowData['timezone_rows'] = json_encode($rowData['timezone_rows'], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES );
            $upsertData[] = $rowData;

            // When the batch size is reached, perform the upsert and reset the array
            if (count($upsertData) >= $batchSize) {
                \App\Models\Resources\ResCountry::upsert($upsertData, ['code'], ['name', 'updated_at']);
                $upsertData = []; // Reset the array for the next batch
            }
        }

        if (!empty($upsertData)) {
            print_r($listDuplicated);
            \App\Models\Resources\ResCountry::upsert($upsertData, ['code'], ['name', 'updated_at']);
        }
    }
}
