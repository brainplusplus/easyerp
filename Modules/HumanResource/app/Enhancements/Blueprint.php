<?php

namespace Modules\HumanResource\Enhancements;

use App\Helpers\StringHelper;
use App\Models\InternalResources\Modules\IrTriggerJsonColumn;
use Illuminate\Database\Query\Expression;
use App\Enhancements\Blueprint as BaseBlueprint;

class Blueprint extends BaseBlueprint
{
    public function skill_type_id($prefix = "")
    {
        $column_id = "skill_type_id";
        $this->column_id($column_id, $prefix);
    }
    public function skill_type_row($driver, $prefix="")
    {

        $column_id = "skill_type_id";
        $column_json = "skill_type_row";
        $table_source = "hr_skill_types";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }
    public function department_id($prefix = "")
    {
        $column_id = "department_id";
        $this->column_id($column_id, $prefix);
    }
    public function department_row($driver, $prefix="")
    {
        $column_id = "department_id";
        $column_json = "department_row";
        $table_source = "hr_departments";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }
    public function departure_reason_id($prefix = "")
    {
        $column_id = "departure_reason_id";
        $this->column_id($column_id, $prefix);
    }
    public function departure_reason_row($driver, $prefix="")
    {
        $column_id = "departure_reason_id";
        $column_json = "departure_reason_row";
        $table_source = "hr_departure_reasons";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }
    public function job_id($prefix = "")
    {
        $column_id = "job_id";
        $this->column_id($column_id, $prefix);
    }
    public function job_row($driver, $prefix="")
    {

        $column_id = "job_id";
        $column_json = "job_row";
        $table_source = "hr_jobs";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }
    public function marital_status_id($prefix = "")
    {
        $column_id = "marital_status_id";
        $this->column_id($column_id, $prefix);
    }
    public function marital_status_row($driver, $prefix="")
    {

        $column_id = "marital_status_id";
        $column_json = "marital_status_row";
        $table_source = "hr_marital_statuses";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }
    public function religion_id($prefix = "")
    {
        $column_id = "religion_id";
        $this->column_id($column_id, $prefix);
    }
    public function religion_row($driver, $prefix="")
    {
        $column_id = "religion_id";
        $column_json = "religion_row";
        $table_source = "hr_religions";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }
    public function degree_id($prefix = "")
    {
        $column_id = "degree_id";
        $this->column_id($column_id, $prefix);
    }
    public function degree_row($driver, $prefix="")
    {

        $column_id = "degree_id";
        $column_json = "degree_row";
        $table_source = "hr_degrees";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }
    public function insurance_provider_id($prefix = "")
    {
        $column_id = "insurance_provider_id";
        $this->column_id($column_id, $prefix);
    }
    public function insurance_provider_row($driver, $prefix="")
    {
        $column_id = "insurance_provider_id";
        $column_json = "insurance_provider_row";
        $table_source = "hr_insurance_providers";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }
    public function manager_id($prefix = "")
    {
        $column_id = "manager_id";
        $this->column_id($column_id, $prefix);
    }
    public function manager_row($driver, $prefix="")
    {
        $column_id = "manager_id";
        $column_json = "manager_row";
        $table_source = "hr_employees";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function employment_type_id($prefix = "")
    {
        $column_id = "employment_type_id";
        $this->column_id($column_id, $prefix);
    }
    public function employment_type_row($driver, $prefix="")
    {

        $column_id = "employment_type_id";
        $column_json = "employment_type_row";
        $table_source = "hr_employment_types";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }
    public function grade_id($prefix = "")
    {
        $column_id = "grade_id";
        $this->column_id($column_id, $prefix);
    }
    public function grade_row($driver, $prefix="")
    {

        $column_id = "grade_id";
        $column_json = "grade_row";
        $table_source = "hr_employee_grades";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }
    public function working_type_id($prefix = "")
    {
        $column_id = "working_type_id";
        $this->column_id($column_id, $prefix);
    }
    public function working_type_row($driver, $prefix="")
    {

        $column_id = "working_type_id";
        $column_json = "working_type_row";
        $table_source = "hr_working_types";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function hr_tag_ids($driver, $prefix = "")
    {
        $column_id = "tag_ids";
        $this->column_ids($driver, $column_id, $prefix);
    }
    public function hr_tag_rows($driver, $prefix="")
    {
        $column_id = "tag_ids";
        $column_json = "tag_rows";
        $table_source = "hr_tags";

        $this->jsonArrayWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

}
