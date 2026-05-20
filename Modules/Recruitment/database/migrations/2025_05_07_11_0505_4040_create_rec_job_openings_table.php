<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\Recruitment\Enhancements\Blueprint;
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

        $schema->create('rec_job_openings', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->boolean('is_using_date')->default(true);
            $table->timestamp('start_date', 0)->nullable();
            $table->timestamp('end_date', 0)->nullable();
            $table->integer('total_position')->default(1);
            $table->integer('min_experience')->default(0);
            $table->integer('max_experience')->default(0);
            $table->boolean('is_show_salary')->default(true);
            $table->money($driver,'min_salary');
            $table->money($driver,'max_salary');
            $table->enum('salary_period', ['hourly', 'daily', 'monthly', 'yearly','fixed'])->default('monthly');
            $table->job_row($driver);
            $table->location_row($driver);
            $table->employment_type_row($driver);
            $table->working_type_row($driver);
            $table->hr_tag_rows($driver);
            $table->jsonArray($driver,'skill_rows');
            $table->boolean('has_questions')->default(false);
            $table->question_rows($driver);
            $table->boolean('has_requirements')->default(false);
            $table->requirement_rows($driver);
            $table->jsonArray($driver, 'other_requirements');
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
        Schema::dropIfExists('rec_job_openings');
    }
};
