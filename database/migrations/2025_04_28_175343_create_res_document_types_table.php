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

        $schema->create('res_document_types', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->string('module_name',50)->nullable();
            $table->string('model_name',50)->nullable();
            $table->string('table_name',50)->nullable();
            $table->string('code',100);
            $table->string('name',100);
            $table->text('description')->nullable();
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
        Schema::dropIfExists('res_document_types');
    }
};
