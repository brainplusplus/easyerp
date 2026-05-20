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

        $schema->create('pch_purchase_orders', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->branch_row($driver);
            $table->department_row($driver);
            $table->string('code',50)->nullable();
            $table->vendor_row($driver);
            $table->boolean('is_item_reserved')->default(false);

            $table->nullableUuidMorphs('documentable'); //sumbernya
            $table->string('documentable_source_type')->nullable(); //internal, dropship, incoming, outgoing, repair, return
            $table->string('documentable_source_sub_type')->nullable(); //receive, binning, issuing, warehouse_transfer
            $table->string('documentable_no')->nullable();
            $table->string('documentable_url')->nullable();

            $table->nullableUuidMorphs('requestable'); //penerima / pengirim
            $table->string('requestable_source_type')->nullable(); //user, employee, vendor, customer
            $table->timestamp('requestable_at')->nullable();
            $table->nullableUuidMorphs('checkable'); //penerima / pengirim
            $table->string('checkable_source_type')->nullable(); //user, employee, vendor, customer
            $table->timestamp('checkable_at')->nullable();
            $table->nullableUuidMorphs('approvalable'); //penerima / pengirim
            $table->string('approvalable_source_type')->nullable(); //user, employee, vendor, customer
            $table->timestamp('approvalable_at')->nullable();


            $table->text('note')->nullable();
            $table->string('type',50)->nullable(); //internal, dropship, incoming, outgoing, repair, return

            $table->warehouse_row($driver);
            $table->location_row($driver);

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
        Schema::dropIfExists('pch_purchase_orders');
    }
};
