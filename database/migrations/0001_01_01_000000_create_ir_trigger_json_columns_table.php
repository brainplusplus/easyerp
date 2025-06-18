<?php

use Illuminate\Database\Migrations\Migration;
use App\Enhancements\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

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

        $schema->create('ir_trigger_json_columns', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->string('source_table')->index();
            $table->string('source_field_id')->nullable();
            $table->string('destination_table')->nullable();
            $table->string('destination_field_id')->nullable();
            $table->string('destination_field_target')->nullable();
            $table->string('destination_field_type')->nullable(); // single or array
            $table->string('json_type')->nullable()->default('minimal'); //full, rows, minimal => remove _row, _rows, *_name (timestamp)
            $table->jsonArray($driver,'options');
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
