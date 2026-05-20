<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\Purchasing\Enhancements\Blueprint;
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

        $schema->create('pch_purchase_order_manifests', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->branch_row($driver);
            $table->uuid('purchase_order_id')->nullable()->index();
            $table->location_row($driver);
            $table->location_row($driver,"destination");
            $table->boolean('is_item_reserved')->default(true);
            $table->item_row($driver);
            $table->string('item_name')->nullable();
            $table->string('asset_classification')->default('non_asset')->nullable();
            $table->string('item_status')->default('new')->nullable();
            $table->uom_row($driver);
            $table->string('waybill_no',50)->nullable();
            $table->text('spesification')->nullable();
            $table->text('description')->nullable();
            $table->money($driver, 'weight');
            $table->money($driver, 'qty');
            $table->money($driver, 'qty_counted');
            $table->money($driver, 'qty_difference');
            $table->money($driver, 'unit_cost');
            $table->money($driver, 'unit_cost_total');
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
        Schema::dropIfExists('pch_purchase_order_manifests');
    }
};
