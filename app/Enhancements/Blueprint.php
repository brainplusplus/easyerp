<?php

namespace App\Enhancements;

use App\Helpers\StringHelper;
use App\Models\InternalResources\Modules\IrTriggerJsonColumn;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\Schema\Blueprint as BaseBlueprint;
use Illuminate\Support\Fluent;

class Blueprint extends BaseBlueprint
{

    public function userByAndTimestamps($precision = 0)
    {
        $this->string('external_id', 64)->nullable()->unique();
        $this->timestamp('created_at', $precision)->nullable();
        $this->uuid('created_by')->nullable();
        $this->string('created_name', 100)->nullable();


        $this->timestamp('updated_at', $precision)->nullable();
        $this->uuid('updated_by')->nullable();
        $this->string('updated_name', 100)->nullable();
    }

    public function userByAndSoftDelete($precision = 0)
    {
        $this->timestamp('deleted_at', $precision)->nullable();
        $this->uuid('deleted_by')->nullable();
        $this->string('deleted_name', 100)->nullable();
    }

    public function userByAndTimestampsAndSoftDelete($precision = 0)
    {
        $this->userByAndTimestamps($precision);
        $this->userByAndSoftDelete($precision);
    }

    public function timestampsAndSoftDelete($precision = 0)
    {
        $this->timestamps($precision);
        $this->softDeletes('deleted_at', $precision)->nullable();
    }

    public function archived_at($precision = 0)
    {
        $this->timestamp('archived_at', $precision)->nullable();
    }

    public function jsonObject($driver, $name)
    {
        if ($driver === 'pgsql') {
            $this->jsonb($name)->nullable()->default(new Expression("'{}'::jsonb"));
        } else {
            $this->json($name)->nullable()->default(new Expression('(JSON_OBJECT())'));
        }
    }


    public function jsonArray($driver, $name)
    {
        if ($driver === 'pgsql') {
            $this->jsonb($name)->nullable()->default(new Expression("'[]'::jsonb"));
        } else {
            $this->json($name)->nullable()->default(new Expression('(JSON_ARRAY())'));
        }
    }

    public function column_id($column_id, $prefix = "")
    {
        if (!empty($prefix)) {
            $prefix = $prefix . "_";
        }
        $column_id = $prefix . $column_id;

        $this->uuid($column_id)->nullable()->index();
    }

    public function column_ids($driver, $column_id, $prefix = "")
    {
        if (!empty($prefix)) {
            $prefix = $prefix . "_";
        }
        $column_id = $prefix . $column_id;

        $this->jsonArray($driver, $column_id);
    }

    public function jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix = "", $is_insert_trigger = true, $json_type = 'minimal')
    {
        if (!empty($prefix)) {
            $prefix = $prefix . "_";
        }
        $column_id = $prefix . $column_id;
        $column_json = $prefix . $column_json;

        $this->uuid($column_id)->nullable()->index();
        $this->jsonObject($driver, $column_json);
//        if($is_insert_trigger)
        {
            $this->insertToIrTriggerJsonColumns(
                $table_source, 'id',
                $column_id, $column_json, 'object', $is_insert_trigger, $json_type
            );
        }
    }

    public function triggerJsonObject($driver, $table_source, $column_id, $column_json, $prefix = "", $is_insert_trigger = true, $json_type = 'minimal')
    {
        if (!empty($prefix)) {
            $prefix = $prefix . "_";
        }
        $column_id = $prefix . $column_id;
        $column_json = $prefix . $column_json;
//        if($is_insert_trigger)
        {
            $this->insertToIrTriggerJsonColumns(
                $table_source, 'id',
                $column_id, $column_json, 'object', $is_insert_trigger, $json_type
            );
        }
    }

    public function jsonArrayWithTrigger($driver, $table_source, $column_id, $column_json, $prefix = "", $is_insert_trigger = true)
    {
        if (!empty($prefix)) {
            $prefix = $prefix . "_";
        }
        $column_id = $prefix . $column_id;
        $column_json = $prefix . $column_json;

        $this->jsonArray($driver, $column_id);
        $this->jsonArray($driver, $column_json);
//        if($is_insert_trigger)
        {
            $this->insertToIrTriggerJsonColumns(
                $table_source, 'id',
                $column_id, $column_json, 'array', $is_insert_trigger
            );
        }
    }

    public function triggerJsonArray($driver, $table_source, $column_id, $column_json, $prefix = "", $is_insert_trigger = true)
    {
        if (!empty($prefix)) {
            $prefix = $prefix . "_";
        }
        $column_id = $prefix . $column_id;
        $column_json = $prefix . $column_json;

//        if($is_insert_trigger)
        {
            $this->insertToIrTriggerJsonColumns(
                $table_source, 'id',
                $column_id, $column_json, 'array', $is_insert_trigger
            );
        }
    }

    public function insertToIrTriggerJsonColumns(
        $sourceTable, $sourceFieldId, $destinationFieldId,
        $destinationFieldTarget, $destinationFieldType, $isActive = true, $jsonType = 'minimal')
    {
//        DB::table('ir_trigger_json_columns')->insert([
//            'id' => Str::orderedUuid(),
//            'source_table' => $sourceTable,
//            'source_field_id' => $sourceFieldId,
//            'destination_table' => $this->getTable(),
//            'destination_field_id' => $destinationFieldId,
//            'destination_field_target' => $destinationFieldTarget,
//            'destination_field_type' => $destinationFieldType,
//        ]);
        $id = $sourceTable . $sourceFieldId . $this->getTable() . $destinationFieldId . $destinationFieldTarget . $destinationFieldType;
        $id = StringHelper::GenerateUUIDFromNamespaceAndString((new IrTriggerJsonColumn())->getTable(),$id);
        $data = [
            'id' => $id,
            'source_table' => $sourceTable,
            'source_field_id' => $sourceFieldId,
            'destination_table' => $this->getTable(),
            'destination_field_id' => $destinationFieldId,
            'destination_field_target' => $destinationFieldTarget,
            'destination_field_type' => $destinationFieldType,
            'json_type' => $jsonType,
            'is_active' => $isActive
        ];
        $list = [];
        $list[] = $data;
        IrTriggerJsonColumn::upsert($list, ['id'], ['destination_field_type']);
    }

    public function user_id($prefix = "")
    {
        $column_id = "user_id";
        $this->column_id($column_id, $prefix);
    }

    public function user_row($driver, $prefix = "")
    {
        $column_id = "user_id";
        $column_json = "user_row";
        $table_source = "res_users";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function group_id($prefix = "")
    {
        $column_id = "group_id";
        $this->column_id($column_id, $prefix);
    }

    public function group_row($driver, $prefix = "")
    {
        $column_id = "group_id";
        $column_json = "group_row";
        $table_source = "res_groups";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function document_type_id($prefix = "")
    {
        $column_id = "document_type_id";
        $this->column_id($column_id, $prefix);
    }

    public function document_type_row($driver, $prefix = "", $isInsertTrigger = true)
    {
        $column_id = "document_type_id";
        $column_json = "document_type_row";
        $table_source = "res_document_types";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix, $isInsertTrigger);

    }

    public function industry_id($prefix = "")
    {
        $column_id = "industry_id";
        $this->column_id($column_id, $prefix);
    }

    public function industry_row($driver, $prefix = "")
    {
        $column_id = "industry_id";
        $column_json = "industry_row";
        $table_source = "res_industries";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);

    }

    public function currency_id($prefix = "")
    {
        $column_id = "currency_id";
        $this->column_id($column_id, $prefix);
    }

    public function currency_row($driver, $prefix = "")
    {
        $column_id = "currency_id";
        $column_json = "currency_row";
        $table_source = "res_currencies";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function uom_category_id($prefix = "")
    {
        $column_id = "uom_category_id";
        $this->column_id($column_id, $prefix);
    }

    public function uom_category_row($driver, $prefix = "")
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

    public function uom_row($driver, $prefix = "")
    {
        $column_id = "uom_id";
        $column_json = "uom_row";
        $table_source = "inv_uoms";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function company_id($prefix = "")
    {
        $column_id = "company_id";
        $this->column_id($column_id, $prefix);
    }

    public function company_row($driver, $prefix = "")
    {
        $column_id = "company_id";
        $column_json = "company_row";
        $table_source = "res_companies";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function company_trigger($driver, $prefix = "")
    {
        $column_id = "company_id";
        $column_json = "company_row";
        $table_source = "res_companies";

        $this->triggerJsonObject($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function company_ids($driver, $prefix = "")
    {
        $column_id = "company_ids";
        $this->column_ids($driver, $column_id, $prefix);
    }
    public function company_rows($driver, $prefix = "")
    {
        $column_id = "company_ids";
        $column_json = "company_rows";
        $table_source = "res_companies";

        $this->jsonArrayWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function branch_id($prefix = "")
    {
        $column_id = "branch_id";
        $this->column_id($column_id, $prefix);
    }

    public function branch_row($driver, $prefix = "")
    {
        $column_id = "branch_id";
        $column_json = "branch_row";
        $table_source = "res_branches";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function bank_id($prefix = "")
    {
        $column_id = "bank_id";
        $this->column_id($column_id, $prefix);
    }

    public function bank_row($driver, $prefix = "")
    {
        $column_id = "bank_id";
        $column_json = "bank_row";
        $table_source = "res_banks";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function location_id($prefix = "")
    {
        $column_id = "location_id";
        $this->column_id($column_id, $prefix);
    }

    public function location_row($driver, $prefix = "")
    {
        $column_id = "location_id";
        $column_json = "location_row";
        $table_source = "res_locations";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function timezone_id($prefix = "")
    {
        $column_id = "timezone_id";
        $this->column_id($column_id, $prefix);
    }

    public function timezone_row($driver, $prefix = "")
    {
        $column_id = "timezone_id";
        $column_json = "timezone_row";
        $table_source = "res_timezones";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function timezone_ids($driver, $prefix = "")
    {
        $column_id = "timezone_ids";
        $this->column_ids($driver, $column_id, $prefix);
    }

    public function timezone_rows($driver, $prefix = "")
    {
        $column_id = "timezone_ids";
        $column_json = "timezone_rows";
        $table_source = "res_timezones";

        $this->jsonArrayWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function country_id($prefix = "")
    {
        $column_id = "country_id";
        $this->column_id($column_id, $prefix);
    }

    public function country_row($driver, $prefix = "")
    {
        $column_id = "country_id";
        $column_json = "country_row";
        $table_source = "res_countries";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix, false);
    }

    public function module_id($prefix = "")
    {
        $column_id = "module_id";
        $this->column_id($column_id, $prefix);
    }

    public function module_row($driver, $prefix = "")
    {
        $column_id = "module_id";
        $column_json = "module_row";
        $table_source = "res_modules";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function language_id($prefix = "")
    {
        $column_id = "language_id";
        $this->column_id($column_id, $prefix);
    }

    public function language_row($driver, $prefix = "")
    {
        $column_id = "language_id";
        $column_json = "language_row";
        $table_source = "res_languages";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function item_category_id($prefix = "")
    {
        $column_id = "item_category_id";
        $this->column_id($column_id, $prefix);
    }

    public function item_category_row($driver, $prefix = "")
    {
        $column_id = "item_category_id";
        $column_json = "item_category_row";
        $table_source = "inv_item_categories";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function parent_id($prefix = "")
    {
        $column_id = "parent_id";
        $this->column_id($column_id, $prefix);
    }

    public function parent_row($driver, $has_complete_name = false, $has_parent_json = true, $has_parent_type_path = false, $parent_type_path_field_name = 'parent_type_path')
    {
        $this->uuid('parent_id')->nullable()->index();
        if($has_parent_json) {
            $this->jsonObject($driver, 'parent_row');
        }
        $this->text('parent_path')->nullable();
        if($has_parent_type_path){
            $this->text($parent_type_path_field_name)->nullable();}
        if ($has_complete_name) {
            $this->text('complete_name')->nullable();
        }
        if($has_parent_json) {
            $this->insertToIrTriggerJsonColumns(
                $this->getTable(), 'id',
                'parent_id', 'parent_row', 'object'
            );
        }
    }

    public function imagePhoto($name = 'photo')
    {
        $this->string($name . '_url', 255)->nullable();
    }

    public function imageLogo($name = 'logo')
    {
        $this->string($name . '_url', 255)->nullable();
    }

    public function emailAndPhone($prefix = "")
    {
        if (!empty($prefix)) {
            $prefix = $prefix . "_";
        }

        $this->string($prefix . 'email', 255)->nullable();
        $this->string($prefix . 'phone', 25)->nullable();
        $this->string($prefix . 'mobile', 25)->nullable();
    }

    public function lat_lon()
    {
        $this->numeric('latitude')->default(0)->nullable();
        $this->numeric('longitude')->default(0)->nullable();
    }

    public function addressAndAdministrativeDivision($driver, $prefix = "")
    {

        $this->country_row($driver, $prefix);
        if (!empty($prefix)) {
            $prefix = $prefix . "_";
        }
        $this->uuid($prefix . 'state_id')->nullable()->index();
        $this->jsonObject($driver, $prefix . 'state_row');
        $this->uuid($prefix . 'city_id')->nullable()->index();
        $this->jsonObject($driver, $prefix . 'city_row');
        $this->uuid($prefix . 'sub_district_id')->nullable()->index();
        $this->jsonObject($driver, $prefix . 'sub_district_row');
        $this->uuid($prefix . 'village_id')->nullable()->index();
        $this->jsonObject($driver, $prefix . 'village_row');
//        $this->jsonArray($driver, 'administrative_divisions');
        $this->text($prefix . 'address')->nullable();
        $this->text($prefix . 'address_line_2')->nullable();
        $this->string($prefix . 'postal_code')->nullable();
        $this->string($prefix . 'neighborhood_code')->nullable();
    }

    public function cost_center_id($prefix = "")
    {
        $column_id = "cost_center_id";
        $this->column_id($column_id, $prefix);
    }

    public function cost_center_row($driver, $prefix = "")
    {
        $column_id = "cost_center_id";
        $column_json = "cost_center_row";
        $table_source = "acc_cost_centers";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function money($driver, $name)
    {
//        $this->decimal($name, 18, 4)->default(0)->nullable();

        if ($driver === 'pgsql') {
            $this->numeric($name)->default(0)->nullable();
        } else {
            $this->decimal($name, 18, 4)->default(0)->nullable();
        }
    }

    public function numeric(string $column, ?int $precision = null, ?int $scale = null): Fluent
    {
        return $this->addColumn('numeric', $column, compact('precision', 'scale'));
    }

    public function partner_category_id($prefix = "")
    {
        $column_id = "partner_category_id";
        $this->column_id($column_id, $prefix);
    }

    public function partner_category_row($driver, $prefix = "")
    {
        $column_id = "partner_category_id";
        $column_json = "partner_category_row";
        $table_source = "res_partner_categories";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }

    public function vendor_id($prefix = "")
    {
        $column_id = "vendor_id";
        $this->column_id($column_id, $prefix);
    }

    public function vendor_row($driver, $prefix = "")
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

    public function customer_row($driver, $prefix = "")
    {
        $column_id = "customer_id";
        $column_json = "customer_row";
        $table_source = "res_partners";

        $this->jsonObjectWithTrigger($driver, $table_source, $column_id, $column_json, $prefix);
    }
}
