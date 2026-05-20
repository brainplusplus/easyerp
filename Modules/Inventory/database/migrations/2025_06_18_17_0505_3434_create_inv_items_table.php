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
        if (!Schema::hasTable('inv_items')) {

            $schema->create('inv_items', function (Blueprint $table) use ($driver) {
                $table->uuid('id')->primary();
                $table->company_row($driver);
                $table->string("code");
                $table->string("name");
                $table->string("serial_number")->nullable();
                $table->boolean('can_be_sold')->default(true);
                $table->boolean('can_be_purchased')->default(true);
                $table->boolean('can_be_expensed')->default(false);
                $table->imagePhoto();
                $table->uom_row($driver);
                $table->uom_row($driver, "purchase");
                $table->item_type_row($driver);
                $table->item_alternative_row($driver);
                $table->brand_row($driver);
                $table->string('hs_code')->nullable();
                $table->money($driver, "weight");
                $table->money($driver, "volume");
                $table->location_row($driver, "production");
                $table->location_row($driver, "inventory");
                $table->country_row($driver, "origin");
                $table->money($driver, "price");
                $table->text('description')->nullable();
                $table->string('tracking')->nullable();
                $table->jsonArray($driver, "attributes");
                $table->jsonArray($driver, "packagings");
                $table->jsonArray($driver, "vendors");
                $table->money($driver, 'qty_on_hand');
                $table->money($driver, 'qty_free_to_use');
                $table->money($driver, 'qty_incoming');
                $table->money($driver, 'qty_outgoing');
                $table->money($driver, 'qty_forecast_min');
                $table->money($driver, 'qty_forecast_max');
                $table->boolean('is_template')->default(false);
                $table->boolean('is_using_seq_number')->default(false);
                $table->jsonArray($driver, "add_fields");
                $table->userByAndTimestampsAndSoftDelete();
            });

            \Modules\Inventory\Database\Seeders\InvItemSeeder::up();

        } else{
            $schema->table('inv_items', function (Blueprint $table) use ($driver) {
                $table->company_trigger($driver);
                $table->uom_trigger($driver);
                $table->uom_trigger($driver, "purchase");
                $table->item_type_trigger($driver);
                $table->item_alternative_trigger($driver);
                $table->brand_trigger($driver);
                $table->location_trigger($driver, "production");
                $table->location_trigger($driver, "inventory");
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
//        Schema::dropIfExists('inv_items');
    }
};
