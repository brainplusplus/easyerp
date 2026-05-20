<?php

namespace Modules\Accounting\Enhancements;

use App\Helpers\StringHelper;
use App\Models\InternalResources\Modules\IrTriggerJsonColumn;
use Illuminate\Database\Query\Expression;
use App\Enhancements\Blueprint as BaseBlueprint;

class Blueprint extends BaseBlueprint
{
    public function asset_category_id($prefix = "")
    {
        $column_id = "asset_category_id";
        $this->column_id($column_id, $prefix);
    }
    public function asset_category_row($driver, $prefix="")
    {

        $column_id = "asset_category_id";
        $column_json = "asset_category_row";
        $table_source = "acc_asset_categories";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }
    public function asset_id($prefix = "")
    {
        $column_id = "asset_id";
        $this->column_id($column_id, $prefix);
    }
    public function asset_row($driver, $prefix="")
    {

        $column_id = "asset_id";
        $column_json = "asset_row";
        $table_source = "acc_assets";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

}
