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

        $schema->create('res_countries', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->string('code',5)->unique();
            $table->string('name',50);
            $table->string('name_position',6);
            $table->integer('phone_code');
            $table->string('vat_label',20)->nullable();
            $table->string('address_format')->nullable();
            $table->boolean('state_required')->default(false);
            $table->boolean('zip_required')->default(false);
            $table->currency_row($driver);
            $table->string('numeric_code',5)->nullable();
            $table->string('capital',50)->nullable();
            $table->string('tld',5)->nullable();
            $table->string('region',25)->nullable();
            $table->string('subregion', 25)->nullable();
            $table->string('nationality', 50)->nullable();
            $table->string('date_format', 30)->nullable();
            $table->string('time_format', 30)->nullable();
            $table->string('date_format_excel', 30)->nullable();
            $table->string('time_format_excel', 30)->nullable();
            $table->timezone_rows($driver);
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
        Schema::dropIfExists('res_countries');
    }
};
