<?php

namespace Database\Seeders;

use App\Helpers\TenancyHelper;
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
        $company = TenancyHelper::getCurrentCompany();
        for ($i = 1; $i <= 1; $i++) {
            $company_id = $company->id;
            if($i == 3)
                $module_code = "EMPID";
            else
                $module_code = "EMPID";
            $code = ResCompanySequenceNumber::getNextNumber($company_id, $module_code);
            echo $i.".".$code.PHP_EOL;
        }
    }
}
