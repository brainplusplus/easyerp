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

        $schema->create('inv_item_stock_scrap_details', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->uuid('inv_item_stock_scrap_id')->index()->nullable();
            $table->text('notes')->nullable();
            $table->branch_row($driver);
            $table->warehouse_row($driver);
            $table->location_row($driver);
            $table->location_row($driver, "scrap");
            $table->item_row($driver);
            $table->uom_row($driver);
            $table->timestamp('done_datetime')->nullable();
            $table->money($driver, 'qty_on_hand');
            $table->money($driver, 'qty_free_to_use');
            $table->money($driver, 'qty_incoming');
            $table->money($driver, 'qty_outgoing');
            $table->money($driver, 'qty');
            $table->money($driver, 'qty_difference'); // qty_on_hand - qty
            $table->boolean('is_using_seq_number')->default(false);
            $table->string('state',50)->nullable()->default('draft');
            $table->jsonArray($driver,"add_fields");
            $table->userByAndTimestampsAndSoftDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inv_item_stock_scrap_details');
    }
};
