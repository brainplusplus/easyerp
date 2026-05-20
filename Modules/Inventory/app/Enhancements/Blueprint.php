<?php

namespace Modules\Inventory\Enhancements;

use App\Helpers\StringHelper;
use App\Models\InternalResources\Modules\IrTriggerJsonColumn;
use Illuminate\Database\Query\Expression;
use App\Enhancements\Blueprint as BaseBlueprint;

class Blueprint extends BaseBlueprint
{
    public function uom_category_id($prefix = "")
    {
        $column_id = "uom_category_id";
        $this->column_id($column_id, $prefix);
    }
    public function uom_category_row($driver, $prefix="")
    {

        $column_id = "uom_category_id";
        $column_json = "uom_category_row";
        $table_source = "inv_uom_categories";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function uom_id($prefix = "")
    {
        $column_id = "uom_id";
        $this->column_id($column_id, $prefix);
    }
    public function uom_row($driver, $prefix="")
    {

        $column_id = "uom_id";
        $column_json = "uom_row";
        $table_source = "inv_uoms";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function uom_trigger($driver, $prefix="")
    {

        $column_id = "uom_id";
        $column_json = "uom_row";
        $table_source = "inv_uoms";

        $this->triggerJsonObject($driver, $table_source, $column_id, $column_json, $prefix);
    }


    public function item_type_id($prefix = "")
    {
        $column_id = "item_type_id";
        $this->column_id($column_id, $prefix);
    }
    public function item_type_row($driver, $prefix="")
    {

        $column_id = "item_type_id";
        $column_json = "item_type_row";
        $table_source = "inv_item_types";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function item_type_trigger($driver, $prefix="")
    {

        $column_id = "item_type_id";
        $column_json = "item_type_row";
        $table_source = "inv_item_types";

        $this->triggerJsonObject($driver, $table_source, $column_id, $column_json, $prefix);
    }


    public function item_alternative_id($prefix = "")
    {
        $column_id = "item_alternative_id";
        $this->column_id($column_id, $prefix);
    }
    public function item_alternative_row($driver, $prefix="")
    {

        $column_id = "item_alternative_id";
        $column_json = "item_alternative_row";
        $table_source = "inv_item_alternatives";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function item_alternative_trigger($driver, $prefix="")
    {

        $column_id = "item_alternative_id";
        $column_json = "item_alternative_row";
        $table_source = "inv_item_alternatives";

        $this->triggerJsonObject($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function item_category_id($prefix = "")
    {
        $column_id = "item_category_id";
        $this->column_id($column_id, $prefix);
    }
    public function item_category_row($driver, $prefix="")
    {

        $column_id = "item_category_id";
        $column_json = "item_category_row";
        $table_source = "inv_item_categories";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }


    public function item_id($prefix = "")
    {
        $column_id = "item_id";
        $this->column_id($column_id, $prefix);
    }
    public function item_row($driver, $prefix="")
    {

        $column_id = "item_id";
        $column_json = "item_row";
        $table_source = "inv_items";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix, true, 'full');
    }


    public function location_id($prefix = "")
    {
        $column_id = "location_id";
        $this->column_id($column_id, $prefix);
    }
    public function location_row($driver, $prefix="")
    {

        $column_id = "location_id";
        $column_json = "location_row";
        $table_source = "inv_locations";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function location_trigger($driver, $prefix="")
    {

        $column_id = "location_id";
        $column_json = "location_row";
        $table_source = "inv_locations";

        $this->triggerJsonObject($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function warehouse_id($prefix = "")
    {
        $column_id = "warehouse_id";
        $this->column_id($column_id, $prefix);
    }
    public function warehouse_row($driver, $prefix="")
    {

        $column_id = "warehouse_id";
        $column_json = "warehouse_row";
        $table_source = "inv_warehouses";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function storage_category_id($prefix = "")
    {
        $column_id = "storage_category_id";
        $this->column_id($column_id, $prefix);
    }
    public function storage_category_row($driver, $prefix="")
    {

        $column_id = "storage_category_id";
        $column_json = "storage_category_row";
        $table_source = "inv_storage_categories";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function brand_id($prefix = "")
    {
        $column_id = "brand_id";
        $this->column_id($column_id, $prefix);
    }
    public function brand_row($driver, $prefix="")
    {

        $column_id = "brand_id";
        $column_json = "brand_row";
        $table_source = "inv_brands";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function brand_trigger($driver, $prefix="")
    {

        $column_id = "brand_id";
        $column_json = "brand_row";
        $table_source = "inv_brands";

        $this->triggerJsonObject($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function stock_class_id($prefix = "")
    {
        $column_id = "stock_class_id";
        $this->column_id($column_id, $prefix);
    }
    public function stock_class_row($driver, $prefix="")
    {

        $column_id = "stock_class_id";
        $column_json = "stock_class_row";
        $table_source = "inv_stock_classes";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function stock_category_id($prefix = ""): void
    {
        $column_id = "stock_category_id";
        $this->column_id($column_id, $prefix);
    }
    public function stock_category_row($driver, $prefix="")
    {

        $column_id = "stock_category_id";
        $column_json = "stock_category_row";
        $table_source = "inv_stock_categories";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function vendor_id($prefix = "")
    {
        $column_id = "vendor_id";
        $this->column_id($column_id, $prefix);
    }
    public function vendor_row($driver, $prefix="")
    {

        $column_id = "vendor_id";
        $column_json = "vendor_row";
        $table_source = "res_partners";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function customer_id($prefix = "")
    {
        $column_id = "customer_id";
        $this->column_id($column_id, $prefix);
    }
    public function customer_row($driver, $prefix="")
    {

        $column_id = "customer_id";
        $column_json = "customer_row";
        $table_source = "res_partners";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function partner_id($prefix = "")
    {
        $column_id = "partner_id";
        $this->column_id($column_id, $prefix);
    }
    public function partner_row($driver, $prefix="")
    {

        $column_id = "partner_id";
        $column_json = "partner_row";
        $table_source = "res_partners";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function courier_id($prefix = "")
    {
        $column_id = "courier_id";
        $this->column_id($column_id, $prefix);
    }
    public function courier_row($driver, $prefix="")
    {

        $column_id = "courier_id";
        $column_json = "courier_row";
        $table_source = "res_partners";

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
