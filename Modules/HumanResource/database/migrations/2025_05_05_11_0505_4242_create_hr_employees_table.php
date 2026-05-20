<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Modules\HumanResource\Enhancements\Blueprint;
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
            $table->company_row($driver);
            $table->string("name");
            $table->imagePhoto();
            $table->string('code')->nullable();
            $table->string('code_old')->nullable();
            $table->string('pin_no')->nullable();
            $table->branch_row($driver);
            $table->location_row($driver);
            $table->string('gender')->nullable();
            $table->department_row($driver);
            $table->job_row($driver);
            $table->manager_row($driver);
            $table->employment_type_row($driver);
            $table->grade_row($driver);
            $table->user_row($driver);
            $table->timezone_row($driver);
            $table->hr_tag_rows($driver);

            // date & contract

            $table->date('date_start_contract')->nullable();
            $table->date('date_end_contract')->nullable();
            $table->date('date_offer')->nullable();
            $table->date('date_retirement')->nullable();
            $table->string('source_job_info')->nullable();
            $table->string('rack')->nullable();


            // address & contact
            $table->emailAndPhone("work");
            $table->emailAndPhone();
            $table->addressAndAdministrativeDivision($driver, "current");
            $table->addressAndAdministrativeDivision($driver, "permanent");
            $table->string('emergency_name')->nullable();
            $table->string('emergency_phone')->nullable();
            $table->string('emergency_relation')->nullable();

            // personal
            $table->language_row($driver);
            $table->religion_row($driver);
            $table->bank_row($driver);
            $table->string('bank_account_no',100)->nullable();
            $table->string('bank_account_name', 100)->nullable();

            $table->country_row($driver, "birth");
            $table->string('birth_place')->nullable();
            $table->date('birth_date')->nullable();

            $table->marital_status_row($driver);
            $table->relationNameAndPhone('spouse');
            $table->relationNameAndPhone('mother');
            $table->mediumInteger('marital_children_total')->nullable();
            $table->string('blood_group')->nullable();
            $table->text('family_background')->nullable();
            $table->text('health_details')->nullable();
            $table->insurance_provider_row($driver, "health");
            $table->string('health_insurance_no')->nullable();
            $table->jsonArray($driver, "families");
            $table->degree_row($driver);
            $table->string('degree_field')->nullable();
            $table->string('degree_school')->nullable();
            $table->country_row($driver, "nationality");

            $table->string('identity_no')->nullable();
            $table->string('family_card_no')->nullable();
            $table->string('bpjs_tk_no')->nullable();
            $table->string('bpjs_health_no')->nullable();
            $table->string('npwp_no')->nullable();
            $table->string('ssn_no')->nullable();
            $table->string('passport_no')->nullable();
            $table->date('passport_issue_date')->nullable();
            $table->string('passport_issue_place')->nullable();
            $table->date('passport_expiry_date')->nullable();

            //wp = work permit
            $table->string('wp_no')->nullable();
            $table->string('wp_visa_no')->nullable();
            $table->date('wp_expiry_date')->nullable();
            $table->date('wp_visa_expiry_date')->nullable();
            $table->string('wp_document_url')->nullable();
            $table->boolean('is_non_resident')->default(false);


            //salary
            $table->money($driver, 'salary_ctc');
            $table->currency_row($driver, "salary");
            $table->money($driver, 'salary_base');
            $table->string('salary_mode')->nullable();
            $table->string('salary_period')->nullable();
            $table->cost_center_row($driver, "salary");

            //skills and resume
            $table->jsonArray($driver, "skills");
            $table->jsonArray($driver, "resumes");

            $table->string('payroll_reg_no')->nullable();
            $table->archived_at();
            $table->departure_reason_row($driver);

            $table->uuid('rec_application_id')->index()->nullable();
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
        Schema::dropIfExists('hr_employees');
    }
};
