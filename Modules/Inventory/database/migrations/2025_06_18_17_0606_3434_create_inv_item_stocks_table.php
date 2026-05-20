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

        $schema->create('inv_item_stocks', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->branch_row($driver);
            $table->warehouse_row($driver);
            $table->item_row($driver);
            $table->uom_row($driver);
            $table->stock_category_row($driver);
            $table->uuid('item_stock_class_category_id')->index()->nullable();
            $table->date('inventory_date')->nullable();
            $table->timestamp('in_date')->nullable();
            $table->money($driver, 'qty_on_hand');
            $table->money($driver, 'qty_free_to_use');
            $table->money($driver, 'qty_incoming');
            $table->money($driver, 'qty_outgoing');
            $table->money($driver, 'qty_forecast_min');
            $table->money($driver, 'qty_forecast_max');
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
        Schema::dropIfExists('inv_item_stocks');
    }
};
