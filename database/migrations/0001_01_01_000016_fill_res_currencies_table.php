<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Enhancements\Blueprint;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;

return new class extends Migration
{
    const TABLE = 'res_currencies';
    const DATA_FILE_PATH = 'data/data_currencies.json';
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        \Database\Seeders\ResCurrencySeeder::up();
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
