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
            $table->string('code',20);
            $table->string('name',100);
            $table->string('numbering_default',100)->nullable();
            $table->module_row($driver);
            $table->string('prefix',50)->nullable();
            $table->string('suffix',50)->nullable();
            $table->integer('step_sequence')->default(1);
            $table->integer('next_sequence')->default(1);
            $table->integer('digit_size')->default(5);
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
