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

        $schema->create('inv_item_stock_picking_adjustments', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->branch_row($driver);
            $table->uuid('picking_id')->nullable()->index();
            $table->location_row($driver);
            $table->location_row($driver,"destination");
            $table->item_row($driver);
            $table->uom_row($driver);
            $table->money($driver, 'weight');
            $table->money($driver, 'qty_before');
            $table->money($driver, 'qty');
            $table->money($driver, 'qty_on_hand'); //dari on hand
            $table->money($driver, 'qty_free_to_use');
            $table->money($driver, 'qty_incoming');
            $table->money($driver, 'qty_outgoing');
            $table->money($driver, 'qty_qty_on_hand_diff');
            $table->money($driver, 'qty_qty_free_to_use_diff');
            $table->string('status_qty',50)->nullable()->default('ok'); //ok, over, sort
            $table->string('sub_status_qty',50)->nullable()->default('ok'); //ok, over, sort
            $table->string('state',50)->nullable()->default('draft');
            $table->string('sub_state',50)->nullable()->default('ok');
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
        Schema::dropIfExists('inv_item_stock_picking_adjustments');
    }
};
