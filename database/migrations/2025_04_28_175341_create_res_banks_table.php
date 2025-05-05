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

        $schema->create('res_banks', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->string('code',20)->unique();
            $table->string('swift_code',20);
            $table->string('name',100);
            $table->currency_id($driver);
            $table->country_id($driver);
            $table->imageLogo();
            $table->string('website',255)->nullable();
            $table->timestampsAndSoftDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('res_banks');
    }
};
