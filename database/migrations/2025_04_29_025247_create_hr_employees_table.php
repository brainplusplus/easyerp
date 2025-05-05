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

        $schema->create('hr_employees', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            //data diri
            $table->string('name');
            $table->string('phone');
            $table->string('email');
            $table->integer('age')->default(0);
            $table->date('birth_date')->nullable();
            $table->uuid('marital_status_id')->nullable()->index();
            $table->jsonObject($driver, 'marital_status');
            $table->integer('total_children')->default(0);
            $table->string('marital_code');
            $table->string('identity_number')->nullable();
            $table->addressAndAdministrativeDivision($driver);
            //education and skill
            $table->jsonArray($driver, 'educations');
            $table->jsonArray($driver, 'skills');
            $table->jsonArray($driver, 'trainings');
            //work experience
            $table->jsonArray($driver, 'work_experiences');

            $table->string('status')->nullable();
            $table->timestamp('archived_at', 0)->nullable();
            $table->string('archived_by')->nullable();
            $table->userByAndTimestampsAndSoftDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hr_employees');
    }
};
