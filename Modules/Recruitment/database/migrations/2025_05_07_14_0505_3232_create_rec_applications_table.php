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

        $schema->create('rec_applications', function (Blueprint $table) use ($driver) {
            $table->uuid('id')->primary();
            $table->company_row($driver);
            $table->job_opening_row($driver);
            $table->imagePhoto();
            //data diri
            $table->string('name');
            $table->string('gender')->nullable();
            $table->emailAndPhone();
            $table->integer('age')->default(0);
            $table->date('birth_date')->nullable();
            $table->marital_status_row($driver);
            $table->integer('total_children')->default(0);
            $table->string('marital_code')->nullable();
            $table->string('identity_no')->nullable();
            $table->addressAndAdministrativeDivision($driver, "current");
            $table->addressAndAdministrativeDivision($driver, "permanent");
            //resumes
            $table->jsonArray($driver, 'resumes');
//            $table->jsonArray($driver, 'educations');
//            $table->jsonArray($driver, 'trainings');
//            $table->jsonArray($driver, 'work_experiences');
            $table->jsonArray($driver, 'skills');
            //document
//            $table->jsonArray($driver, 'documents');
            $table->string('emergency_name')->nullable();
            $table->string('emergency_phone')->nullable();
            $table->string('emergency_relation')->nullable();
//            $table->string('cv_url')->nullable();
//            $table->string('identity_card_url')->nullable();
//            $table->string('family_card_url')->nullable();
//            $table->string('drive_license_url')->nullable();
//            $table->string('operator_license_url')->nullable();
//            $table->string('degree_certificate_url')->nullable();
//            $table->string('video_sim_sio_url')->nullable();
//            $table->string('video_operation_url')->nullable();
//            $table->jsonArray($driver, 'certifications');

            $table->boolean('has_requirements')->default(false);
            $table->jsonArray($driver, 'answer_requirements');
            $table->boolean('has_questions')->default(false);
            $table->jsonArray($driver, 'answer_questions');

            $table->timestamp('start_opened_at', 0)->nullable();
            $table->string('start_opened_by')->nullable();
            $table->timestamp('last_opened_at', 0)->nullable();
            $table->string('last_opened_by')->nullable();
            $table->timestamp('start_processed_at', 0)->nullable();
            $table->string('start_processed_by')->nullable();
            $table->timestamp('last_processed_at', 0)->nullable();
            $table->string('last_processed_by')->nullable();
//            $table->jsonArray($driver, 'open_histories');
//            $table->jsonArray($driver, 'process_histories');
//            $table->jsonArray($driver, 'histories');
//            $table->jsonArray($driver, 'comments');
            $table->text('reason')->nullable();
            $table->stage_row($driver);
            $table->stage_status_row($driver);
            $table->utm_source_row($driver);
            $table->utm_medium_row($driver);
            $table->timestamp('archived_at', 0)->nullable();
            $table->string('archived_by')->nullable();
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
        Schema::dropIfExists('rec_applications');
    }
};
