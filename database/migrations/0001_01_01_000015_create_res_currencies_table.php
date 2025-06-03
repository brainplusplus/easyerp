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

        $schema->create('res_currencies', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->string('code',5)->unique();
            $table->string('name',100);
            $table->string('symbol',5)->nullable();
            $table->string('position',6)->nullable();
            $table->string('currency_unit_label',100)->nullable();
            $table->string('currency_subunit_label',100)->nullable();
            $table->string('number_format',30)->nullable();
            $table->string('decimal_point',1)->nullable();
            $table->string('thousands_sep',1)->nullable();
            $table->integer('decimal_places')->nullable();
            $table->double('rounding')->nullable();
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
        Schema::dropIfExists('res_currencies');
    }
};
