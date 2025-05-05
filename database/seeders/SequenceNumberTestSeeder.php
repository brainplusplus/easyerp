<?php

namespace Database\Seeders;

use App\Models\Resources\ResCompanySequenceNumber;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SequenceNumberTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        for ($i = 1; $i <= 7; $i++) {
            $company_id = '01928bdc-5ece-7113-97b0-3ee48f1ebabe';
            if($i == 3)
                $module_code = "JPOSS";
            else
                $module_code = "JPOS";
            $code = ResCompanySequenceNumber::getNextNumber($company_id, $module_code);
            echo $i.".".$code.PHP_EOL;
        }
    }
}
