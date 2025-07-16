<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\Recruitment\Enhancements\Blueprint;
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

        $schema->create('ir_documents', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->uuidMorphs('documentable');
            $table->string('module_name',100)->nullable();
            $table->string('table_name',100)->nullable();
            $table->string('source_name',100)->nullable(); //source name : email incoming,
            $table->string('name')->nullable();
            $table->string('file_url')->nullable();
            $table->string('file_type',100)->nullable(); //image, pdf, etc
            $table->string('mime_type',150)->nullable();
            $table->string('type',50)->nullable(); //email,
            $table->document_type_row($driver,"", false);
            $table->text('data')->nullable();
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
        Schema::dropIfExists('ir_documents');
    }
};
