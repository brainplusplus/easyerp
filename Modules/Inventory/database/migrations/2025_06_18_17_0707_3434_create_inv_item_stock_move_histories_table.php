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

        $schema->create('inv_item_stock_move_histories', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->branch_row($driver);
            $table->branch_row($driver,"destination");
            $table->string('type', 20)->nullable(); //adjustment, scrap, move (jika selain adjusment maupun scrap, maka move)
            $table->string('type_state', 20)->nullable(); //draft, approved, done, dll
            $table->string('code', 100)->nullable();
            $table->string('name', 100)->nullable();
            $table->warehouse_row($driver);
            $table->warehouse_row($driver, "destination");
            $table->location_row($driver);
            $table->location_row($driver,"destination");
            $table->item_row($driver);
            $table->uom_row($driver);
            $table->nullableUuidMorphs('partnerable');
            $table->nullableUuidMorphs('moveable'); //sumbernya
            $table->string('moveable_no', 100)->nullable(); //sumbernya
            $table->nullableUuidMorphs('detail_moveable'); //child dari sumber semisal manifest atau picking,binningnya, jika dari satu sumber (gak ada chldnya), maka otomatis detail juga akan sama dengan parent/moveable
            $table->string('reference')->nullable();
            $table->string('state',30)->nullable(); //done,draft, dll
            $table->timestamp('process_datetime')->nullable();
            $table->timestamp('done_datetime')->nullable();
            $table->money($driver, 'before_qty_on_hand');
            $table->money($driver, 'before_qty_free_to_use');
            $table->money($driver, 'before_qty_incoming');
            $table->money($driver, 'before_qty_outgoing');

            $table->money($driver, 'qty');
            $table->money($driver, 'qty_product');
            $table->money($driver, 'qty_product_uom');

            $table->money($driver, 'after_qty_on_hand');
            $table->money($driver, 'after_qty_free_to_use');
            $table->money($driver, 'after_qty_incoming');
            $table->money($driver, 'after_qty_outgoing');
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
        Schema::dropIfExists('inv_item_stock_move_histories');
    }
};
