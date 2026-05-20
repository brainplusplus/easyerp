<?php

namespace Modules\Recruitment\Enhancements;

use App\Helpers\StringHelper;
use App\Models\InternalResources\Modules\IrTriggerJsonColumn;
use Illuminate\Database\Query\Expression;
use Modules\HumanResource\Enhancements\Blueprint as BaseBlueprint;

class Blueprint extends BaseBlueprint
{
    public function stage_id($prefix = "")
    {
        $column_id = "stage_id";
        $this->column_id($column_id, $prefix);
    }

    public function stage_row($driver, $prefix = "")
    {

        $column_id = "stage_id";
        $column_json = "stage_row";
        $table_source = "rec_stages";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function stage_status_id($prefix = "")
    {
        $column_id = "stage_status_id";
        $this->column_id($column_id, $prefix);
    }

    public function stage_status_row($driver, $prefix = "")
    {

        $column_id = "stage_status_id";
        $column_json = "stage_status_row";
        $table_source = "rec_stage_statuses";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function application_id($prefix = "")
    {
        $column_id = "application_id";
        $this->column_id($column_id, $prefix);
    }

    public function application_row($driver, $prefix = "")
    {

        $column_id = "application_id";
        $column_json = "application_row";
        $table_source = "rec_applications";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix, false);
    }

    public function job_opening_id($prefix = "")
    {
        $column_id = "job_opening_id";
        $this->column_id($column_id, $prefix);
    }

    public function job_opening_row($driver, $prefix = "")
    {

        $column_id = "job_opening_id";
        $column_json = "job_opening_row";
        $table_source = "rec_job_openings";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix, false);
    }

    public function utm_source_id($prefix = "")
    {
        $column_id = "utm_source_id";
        $this->column_id($column_id, $prefix);
    }

    public function utm_source_row($driver, $prefix = "")
    {

        $column_id = "utm_source_id";
        $column_json = "utm_source_row";
        $table_source = "utm_sources";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix, false);
    }

    public function utm_medium_id($prefix = "")
    {
        $column_id = "utm_medium_id";
        $this->column_id($column_id, $prefix);
    }

    public function utm_medium_row($driver, $prefix = "")
    {

        $column_id = "utm_medium_id";
        $column_json = "utm_medium_row";
        $table_source = "utm_mediums";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix, false);
    }

    public function requirement_ids($driver, $prefix = "")
    {
        $column_id = "requirement_ids";
        $this->column_ids($driver, $column_id, $prefix);
    }
    public function requirement_rows($driver, $prefix="")
    {
        $column_id = "requirement_ids";
        $column_json = "requirement_rows";
        $table_source = "rec_requirements";

        $this->jsonArrayWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function question_ids($driver, $prefix = "")
    {
        $column_id = "question_ids";
        $this->column_ids($driver, $column_id, $prefix);
    }
    public function question_rows($driver, $prefix="")
    {
        $column_id = "question_ids";
        $column_json = "question_rows";
        $table_source = "rec_questions";

        $this->jsonArrayWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }
}
