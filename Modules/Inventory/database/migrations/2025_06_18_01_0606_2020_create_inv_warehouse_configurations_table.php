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

        $schema->create('inv_warehouse_configurations', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->uuid('warehouse_id')->nullable()->index();
            $table->location_row($driver,"wh_view");
            $table->location_row($driver,"adjustment");
            $table->location_row($driver,"scrap");
            $table->location_row($driver,"return");
            $table->location_row($driver,"stock");
            $table->location_row($driver,"input");
            $table->location_row($driver,"qc");
            $table->location_row($driver,"packing");
            $table->location_row($driver,"output");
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
        Schema::dropIfExists('inv_warehouse_configurations');
    }
};
