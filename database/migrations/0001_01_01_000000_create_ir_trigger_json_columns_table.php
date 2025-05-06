<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ir_trigger_json_columns', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('source_table')->index();
            $table->string('source_field_id')->nullable();
            $table->string('destination_table')->nullable();
            $table->string('destination_field_id')->nullable();
            $table->string('destination_field_target')->nullable();
            $table->string('destination_field_type')->nullable(); // single or array
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ir_trigger_json_columns');
    }
};
