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

        $schema->create('res_companies', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->string('code',255)->unique();
            $table->string('name',100);
            $table->currency_row($driver);
            $table->industry_row($driver);
            $table->boolean('is_group')->default(false);
            $table->parent_row($driver);
            $table->string('tax_id',50)->nullable();
            $table->string('company_reg_id',50)->nullable();
            $table->string('logo',255)->nullable();
            $table->string('website',255)->nullable();
            $table->addressAndAdministrativeDivision($driver);
            $table->boolean('is_using_seq_number')->default(false);
            $table->jsonArray($driver, "add_fields");
            $table->userByAndTimestampsAndSoftDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('res_companies');
    }
};
