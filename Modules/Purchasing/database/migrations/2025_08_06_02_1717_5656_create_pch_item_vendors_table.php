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

        $schema->create('pch_item_vendors', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->item_row($driver);
            $table->vendor_row($driver);
            $table->money($driver, "price");
            $table->integer("delivery_lead_time")->default(0);
            $table->boolean('is_visible')->default(true);
            $table->jsonArray($driver,"add_fields");
            $table->userByAndTimestampsAndSoftDelete();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pch_item_vendors');
    }
};
