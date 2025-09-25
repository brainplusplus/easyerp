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

        $schema->create('res_company_sequence_numbers', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->branch_row($driver);
            $table->string('model')->nullable();
            $table->string('table_name')->nullable();
            $table->string('field_name')->nullable();
            $table->string('code',100);
            $table->string('name',100);
            $table->module_row($driver);
            $table->jsonArray($driver, 'group_rows');
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(["company_id", "code", "table_name"], 'res_company_sequence_numbers_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $schema = DB::connection()->getSchemaBuilder();

        $schema->blueprintResolver(function($table, $callback) {
            return new Blueprint($table, $callback);
        });

        $schema->table('res_company_sequence_numbers', function (Blueprint $table) {
            $table->dropUnique('res_company_sequence_numbers_unique');
        });
        $schema->dropIfExists('res_company_sequence_numbers');
    }
};
