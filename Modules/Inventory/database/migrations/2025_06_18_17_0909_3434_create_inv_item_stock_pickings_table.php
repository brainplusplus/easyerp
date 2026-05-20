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

        $schema->create('inv_item_stock_pickings', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->branch_row($driver);
            $table->parent_row($driver, true, false, true, 'parent_sub_type_path');
            $table->string('code',50)->nullable();
            $table->boolean('is_item_reserved')->default(true); //apakah barang yg di stok atau bukan, semisal spanduk (bukan di stok)

            $table->department_row($driver);
            $table->asset_row($driver);
            $table->integer('hm_odo_meter')->default(0);

            $table->nullableUuidMorphs('documentable'); //sumbernya
            $table->string('documentable_source_type')->nullable(); //internal, dropship, incoming, outgoing, repair, return
            $table->string('documentable_source_sub_type')->nullable(); //receive, binning, issuing, warehouse_transfer
            $table->string('documentable_no')->nullable();
            $table->string('documentable_url')->nullable();

            $table->nullableUuidMorphs('requestable'); //penerima / pengirim
            $table->string('requestable_source_type')->nullable(); //user, employee, vendor, customer
            $table->timestamp('requestable_at')->nullable();
            $table->nullableUuidMorphs('approvalable'); //penerima / pengirim
            $table->string('approvalable_source_type')->nullable(); //user, employee, vendor, customer
            $table->timestamp('approvalable_at')->nullable();
            $table->nullableUuidMorphs('pickingable');
            $table->string('pickingable_source_type')->nullable();
            $table->timestamp('pickingable_at')->nullable();
            $table->nullableUuidMorphs('issuable'); //penerima / pengirim
            $table->string('issuable_source_type')->nullable(); //user, employee, vendor, customer
            $table->timestamp('issuable_at')->nullable();
            $table->nullableUuidMorphs('receivingable'); //penerima / pengirim
            $table->string('receivingable_source_type')->nullable(); //user, employee, vendor, customer
            $table->timestamp('receivingable_at')->nullable();
            $table->nullableUuidMorphs('acquittable'); //penerima / pengirim
            $table->string('acquittable_source_type')->nullable(); //user, employee, vendor, customer
            $table->timestamp('acquittable_at')->nullable();

            $table->text('note')->nullable();
            $table->string('type',50)->nullable(); //internal, dropship, incoming, outgoing, repair, return
            $table->string('sub_type',50)->nullable(); //receive, binning, issuing, warehouse_transfer
            $table->string('purpose_type',50)->nullable(); //usage, repair, production
            $table->string('move_type',50)->nullable()->default('direct');
            $table->integer('step')->default(0); // 0 = draft, 1 = confirmed, 2 = approved, 3 = issued, 4 = received, 5 = done/acquitted
            $table->courier_row($driver);
            $table->string('courier_tracking_no',100)->nullable();
            $table->string('courier_tracking_status',100)->nullable();
            $table->money($driver, 'weight');
            $table->warehouse_row($driver);
            $table->location_row($driver);
            $table->warehouse_row($driver,"destination");
            $table->location_row($driver,"destination");

            $table->timestamp('schedule_datetime')->nullable();
            $table->timestamp('process_datetime')->nullable();
            $table->timestamp('done_datetime')->nullable();
            $table->boolean('has_deadline_issue')->default(false);
            $table->boolean('is_printed')->default(false);
            $table->string('status_picking',50)->nullable()->default('complete'); //partial, complete
            $table->string('status_qty',50)->nullable()->default('ok'); //ok, over, sort
            $table->string('sub_status_qty',50)->nullable()->default('ok'); //ok, over, sort
            $table->string('state',50)->nullable()->default('draft');
            $table->string('sub_state',50)->nullable()->default('ok'); //ok, outstanding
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
        Schema::dropIfExists('inv_item_stock_pickings');
    }
};
