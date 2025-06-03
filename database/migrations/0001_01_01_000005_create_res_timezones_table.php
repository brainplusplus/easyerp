<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Enhancements\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $schema = DB::connection()->getSchemaBuilder();
        $driver = DB::getDriverName();

        $schema->blueprintResolver(function($table, $callback) {
            return new Blueprint($table, $callback);
        });

        $schema->create('res_timezones', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->string('code',255)->unique();
            $table->string('name',255);
            $table->integer('gmt_offset')->default(0);
            $table->string('gmt_offset_name',20)->nullable();
            $table->string('abbreviation',5);
            $table->timestampsAndSoftDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('res_timezones');
    }
};



