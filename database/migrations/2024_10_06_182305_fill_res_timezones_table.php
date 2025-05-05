<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Enhancements\Blueprint;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;

return new class extends Migration
{
    const TABLE = 'res_timezones';
    const DATA_FILE_PATH = 'data/data_timezones.json';
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \Database\Seeders\ResTimezoneSeeder::up();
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
