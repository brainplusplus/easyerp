<?php

use Illuminate\Database\Migrations\Migration;
use App\Enhancements\Blueprint;
use Illuminate\Support\Facades\DB;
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

        $schema->create('inv_assets', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->string('code',20)->unique();
            $table->string('old_code',20)->unique();
            $table->string('name',100);
            $table->imagePhoto();
            $table->company_id($driver);
            $table->item_category_id($driver);
            $table->enum('type', ['consumable', 'service', 'product'])->default('service');
            $table->boolean('can_be_sold')->default(true);
            $table->boolean('can_be_purchased')->default(true);
            $table->boolean('can_be_expensed')->default(false);
            $table->uom_id($driver);
            $table->uom_id($driver, "purchase");
            $table->string('rn_type', 50)->nullable();
            $table->string('rn_number', 50)->nullable();
            $table->string('en_number', 50)->nullable();
            $table->string('unit_egi', 50)->nullable();
            $table->string('part_number', 50)->nullable();
            $table->string('criteria_parts')->nullable()->default('FAST MOVING');
            $table->text('description')->nullable();
            $table->text('notes')->nullable();
            $table->userByAndTimestampsAndSoftDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inv_assets');
    }
};
