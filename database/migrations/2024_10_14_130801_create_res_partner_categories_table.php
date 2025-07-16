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

        $schema->create('res_partner_categories', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->string('code')->nullable(); //buat jaga2
            $table->string('name')->nullable();
            $table->string('type')->nullable(); //buat jaga2
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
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
        Schema::dropIfExists('res_partner_categories');
    }
};
