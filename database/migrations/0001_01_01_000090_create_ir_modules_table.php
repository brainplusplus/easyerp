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

        $schema->create('ir_modules', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->string('name',100)->unique();
            $table->string('title',255)->nullable();
            $table->text('description')->nullable();
            $table->string('color')->nullable();
            $table->string('placeholder')->nullable();
            $table->string('icon')->nullable();
            $table->string('version')->nullable();
            $table->string('docs')->nullable();
            $table->string('github')->nullable();
            $table->boolean('is_active')->default(false);
            $table->jsonArray($driver,'providers');
            $table->string('type')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ir_modules');
    }
};
