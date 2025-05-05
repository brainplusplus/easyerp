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

        $schema->create('inv_uoms', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->string('code',20)->unique();
            $table->string('name',100);
            $table->uom_category_id($driver);
            $table->enum('type', ['reference', 'bigger', 'smaller'])->default('bigger');
            $table->decimal('factor',10,5)->default(0);
            $table->decimal('rounding',10,5)->default(0);
            $table->boolean('is_active')->default(true);
            $table->userByAndTimestampsAndSoftDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inv_uoms');
    }
};
