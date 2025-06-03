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

        $schema->create('res_partners', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->parent_row($driver);
            $table->string('name');
            $table->string('title',100);
            $table->boolean('is_company')->default(true);
            $table->boolean('is_vendor')->default(false);
            $table->boolean('is_supplier')->default(false);
            $table->industry_row($driver);
            $table->emailAndPhone();
            $table->string('website', 255)->nullable();
            $table->string('tax_id', 36)->nullable();
            $table->addressAndAdministrativeDivision($driver);
            //            $table->enum('type', ['contact', 'invoice', 'delivery', 'other', 'private'])
//                ->default('contact');
            $table->string('type', 50)->nullable()->default('contact');
            $table->lat_lon();
            $table->text('notes')->nullable();
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_active')->default(true);
            $table->userByAndTimestampsAndSoftDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('res_partners');
    }
};
