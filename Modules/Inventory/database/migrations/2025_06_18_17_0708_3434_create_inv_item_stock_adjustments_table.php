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

        $schema->create('inv_item_stock_adjustments', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->string('code', 100)->nullable();
            $table->string('name', 100)->nullable();
            $table->text('notes')->nullable();
            $table->branch_row($driver);
            $table->warehouse_row($driver);
            $table->timestamp('done_datetime')->nullable();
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
        Schema::dropIfExists('inv_item_stock_adjustments');
    }
};
