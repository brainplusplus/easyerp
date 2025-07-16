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

        $schema->create('ir_feedbacks', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->uuidMorphs('feedbackable');
            $table->string('module_name',100)->nullable();
            $table->string('table_name',100)->nullable();
            $table->string('source_name',100)->nullable(); //source name : email incoming,
            $table->string('name')->nullable();
            $table->string('type',50)->nullable(); //email,
            $table->string('action')->nullable();
            $table->text('data')->nullable();
            $table->money($driver, 'score');
            $table->boolean('is_using_seq_number')->default(false);
            $table->jsonArray($driver,"add_fields");
            $table->userByAndTimestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ir_feedbacks');
    }
};
