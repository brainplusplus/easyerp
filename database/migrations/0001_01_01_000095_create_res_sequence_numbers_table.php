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

        $schema->create('res_sequence_numbers', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->string('table_name',100)->nullable();
            $table->string('field_name')->nullable();
            $table->string('code',100)->unique();
            $table->string('name',100);
            $table->module_row($driver);
            $table->jsonArray($driver, 'group_rows');
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('res_sequence_numbers');
    }
};
