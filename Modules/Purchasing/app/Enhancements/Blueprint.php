<?php

namespace Modules\Purchasing\Enhancements;

use App\Helpers\StringHelper;
use App\Models\InternalResources\Modules\IrTriggerJsonColumn;
use Illuminate\Database\Query\Expression;
use Modules\Inventory\Enhancements\Blueprint as BaseBlueprint;

class Blueprint extends BaseBlueprint
{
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

}
