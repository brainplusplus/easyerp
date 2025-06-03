<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use App\Enhancements\Blueprint;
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
        if (!Schema::hasTable('res_administrative_divisions')) {

            $schema->create('res_administrative_divisions', function (Blueprint $table) use ($driver) {
                $table->uuid('id')->primary();
                $table->string('name', 100);
                $table->uuid('country_id')->nullable()->index();
                $table->string('country_code', 5)->nullable();
                $table->string('country_name', 50)->nullable();
                $table->string('code', 25)->unique();
                $table->string('area_code', 25);
                $table->uuid('parent_id')->nullable()->index();
                $table->string('parent_code', 25)->nullable();
                $table->string('parent_area_code', 25)->nullable();
                $table->string('parent_name', 100)->nullable();
                $table->integer('level')->default(1);
                $table->string('level_type')->nullable();
                $table->string('level_name')->nullable();
                $table->string('zip_code')->nullable();
                $table->double('latitude')->nullable();
                $table->double('longitude')->nullable();
                $table->timestampsAndSoftDelete();

                $table->index(['country_code', 'level', 'parent_code', 'code']);
            });

            \Database\Seeders\ResAdministrativeDivisionsSeeder::up();
        }else {
            $schema->table('res_administrative_divisions', function (Blueprint $table) use ($driver) {

            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
//        Schema::dropIfExists('res_administrative_divisions');
    }
};
