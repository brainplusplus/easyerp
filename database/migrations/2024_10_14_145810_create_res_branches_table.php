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

        $schema->create('res_branches', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->string('code',20)->unique();
            $table->string('name',100);
            $table->addressAndAdministrativeDivision($driver);
            $table->jsonArray($driver, "add_fields");
            $table->userByAndTimestampsAndSoftDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('res_branches');
    }
};
