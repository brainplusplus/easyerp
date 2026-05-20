<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\Inventory\Enhancements\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $schema = DB::connection()->getSchemaBuilder();
        $driver = DB::getDriverName();

        $schema->blueprintResolver(function($table, $callback) {
            return new Blueprint($table, $callback);
        });

        $schema->create('inv_locations', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->parent_row($driver, true);
            $table->string("name");
            $table->string('type', 50)->nullable();
            $table->storage_category_row($driver);
            $table->warehouse_row($driver);
            $table->boolean('is_bin_location')->default(false);
            $table->boolean('is_scrap_location')->default(false);
            $table->boolean('is_return_location')->default(false);
            $table->boolean('is_replenish_location')->default(false);
            $table->integer('cyclic_inventory_frequency')->default(0);
            $table->date('last_inventory_date')->nullable();
            $table->date('next_inventory_date')->nullable();
            $table->boolean('is_using_seq_number')->default(false);
            $table->jsonArray($driver,"add_fields");
            $table->userByAndTimestampsAndSoftDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inv_locations');
    }
};
