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

        $schema->create('res_languages', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->string('code',10)->unique();
            $table->string('name',50);
            $table->string('keyword',100)->nullable();
            $table->string('locale_code',10)->nullable();
            $table->string('direction',3)->nullable();
            $table->string('date_format',30)->nullable();
            $table->string('time_format',30)->nullable();
            $table->integer('week_start')->nullable();
            $table->jsonObject($driver, 'grouping');
            $table->string('decimal_point',1)->nullable();
            $table->string('thousands_sep',1)->nullable();
            $table->boolean('is_active')->default(false);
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
        Schema::dropIfExists('res_languages');
    }
};



