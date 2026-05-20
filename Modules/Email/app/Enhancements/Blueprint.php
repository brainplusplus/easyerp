<?php

namespace Modules\Email\Enhancements;

use App\Helpers\StringHelper;
use App\Models\InternalResources\Modules\IrTriggerJsonColumn;
use Illuminate\Database\Query\Expression;
use App\Enhancements\Blueprint as BaseBlueprint;

class Blueprint extends BaseBlueprint
{
    public function template_id($prefix = "")
    {
        $column_id = "template_id";
        $this->column_id($column_id, $prefix);
    }

    public function template_row($driver, $prefix = "", $isInsertTrigger = true)
    {
        $column_id = "template_id";
        $column_json = "template_row";
        $table_source = "email_templates";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix,
            $isInsertTrigger);
    }

    public function template_ids($driver, $prefix = "")
    {
        $column_id = "template_ids";
        $this->column_ids($driver, $column_id, $prefix);
    }

    public function template_rows($driver, $prefix = "")
    {
        $column_id = "template_ids";
        $column_json = "template_rows";
        $table_source = "email_templates";

        $this->jsonArrayWithTrigger($driver, $table_source, $column_id, $column_json, $prefix,
            true);
    }

    public function outgoing_server_id($prefix = "")
    {
        $column_id = "email_outgoing_server_id";
        $this->column_id($column_id, $prefix);
    }

    public function outgoing_server_row($driver, $prefix = "")
    {
        $column_id = "email_outgoing_server_id";
        $column_json = "email_outgoing_server_row";
        $table_source = "email_outgoing_servers";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix,
            true);
    }

    public function incoming_server_id($prefix = "")
    {
        $column_id = "email_incoming_server_id";
        $this->column_id($column_id, $prefix);
    }

    public function incoming_server_row($driver, $prefix = "")
    {
        $column_id = "email_incoming_server_id";
        $column_json = "email_incoming_server_row";
        $table_source = "email_incoming_servers";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix,
            true);
    }

    public function report_template_ids($driver, $prefix = "")
    {
        $column_id = "report_template_ids";
        $this->column_ids($driver, $column_id, $prefix);
    }

    public function report_template_rows($driver, $prefix = "")
    {
        $column_id = "report_template_ids";
        $column_json = "report_template_rows";
        $table_source = "ir_action_reports";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix,
            false);
    }
}
