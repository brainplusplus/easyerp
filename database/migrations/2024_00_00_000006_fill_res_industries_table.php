<?php

use App\Helpers\StringHelper;
use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use App\Enhancements\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    const TABLE = 'res_industries';
    const DATA_FILE_PATH = 'data/data_industries.json';
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \Database\Seeders\ResIndustrySeeder::up();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
        DB::table(self::TABLE)->truncate();
    }
};
