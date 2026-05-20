<?php

namespace Modules\Marketing\Enhancements;

use App\Helpers\StringHelper;
use App\Models\InternalResources\Modules\IrTriggerJsonColumn;
use Illuminate\Database\Query\Expression;
use App\Enhancements\Blueprint as BaseBlueprint;

class Blueprint extends BaseBlueprint
{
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

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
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

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

}
