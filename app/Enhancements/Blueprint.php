<?php

namespace App\Enhancements;

use App\Helpers\StringHelper;
use App\Models\InternalResources\Modules\IrTriggerJsonColumn;
use Illuminate\Database\Query\Expression;
use Illuminate\Database\Schema\Blueprint as BaseBlueprint;

class Blueprint extends BaseBlueprint
{

    public function userByAndTimestamps($precision = 0)
    {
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

    public function jsonObjectWithTrigger($driver, $id, $json, $sourceTable, $sourceFieldId, $destinationFieldId,
                                                          $destinationFieldTarget)
    {
        $this->uuid($id)->nullable()->index();
        $this->jsonArray($driver, $json);
        $this->insertToIrTriggerJsonColumns(
            $sourceTable, $sourceFieldId, $destinationFieldId,
            $destinationFieldTarget, 'object'
        );
    }

    public function jsonArrayWithTrigger($driver, $id, $json, $sourceTable, $sourceFieldId, $destinationFieldId,
                                          $destinationFieldTarget)
    {
        $this->uuid($id)->nullable()->index();
        $this->jsonArray($driver, $json);
        $this->insertToIrTriggerJsonColumns(
            $sourceTable, $sourceFieldId, $destinationFieldId,
            $destinationFieldTarget, 'array'
        );
    }

    public function insertToIrTriggerJsonColumns(
        $sourceTable, $sourceFieldId, $destinationFieldId,
        $destinationFieldTarget, $destinationFieldType)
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
        $id = $sourceTable.$sourceFieldId.$this->getTable().$destinationFieldId.$destinationFieldTarget.$destinationFieldType;
        $id = StringHelper::GenerateUUIDFromString($id);
        $data = [
            'id' =>$id,
            'source_table' => $sourceTable,
            'source_field_id' => $sourceFieldId,
            'destination_table' => $this->getTable(),
            'destination_field_id' => $destinationFieldId,
            'destination_field_target' => $destinationFieldTarget,
            'destination_field_type' => $destinationFieldType,
        ];
        $list = [];
        $list[] = $data;
        IrTriggerJsonColumn::upsert($list,['id'],['destination_field_type']);
    }


    public function industry_id($driver)
    {
        $this->uuid('industry_id')->nullable()->index();
        $this->jsonObject($driver, 'industry');
        $this->insertToIrTriggerJsonColumns(
            'res_industries', 'id',
            'industry_id', 'industry','object'
        );
    }

    public function currency_id($driver)
    {
        $this->uuid('currency_id')->nullable()->index();
        $this->jsonObject($driver, 'currency');
        $this->insertToIrTriggerJsonColumns(
            'res_currencies', 'id',
            'currency_id', 'currency','object'
        );
    }

    public function uom_category_id($driver)
    {
        $this->uuid('uom_category_id')->nullable()->index();
        $this->jsonObject($driver, 'uom_category');
        $this->insertToIrTriggerJsonColumns(
            'inv_uom_categories', 'id',
            'uom_category_id', 'uom_category','object'
        );
    }

    public function uom_id($driver, $prefix = "")
    {
        $column_id = empty($prefix) ? 'uom_id' : $prefix . '_uom_id';
        $column_json = empty($prefix) ? 'uom' : $prefix . '_uom';

        $this->uuid($column_id)->nullable()->index();
        $this->jsonObject($driver, $column_json);
        $this->insertToIrTriggerJsonColumns(
            'inv_uoms', 'id',
            $column_id, $column_json,'object'
        );
    }

    public function company_id($driver)
    {
        $this->uuid('company_id')->nullable()->index();
        $this->jsonObject($driver, 'company');
        $this->insertToIrTriggerJsonColumns(
            'res_companies', 'id',
            'company_id', 'company','object'
        );
    }

    public function timezone_ids($driver)
    {
        $this->text('timezone_ids')->nullable()->index();
        $this->jsonArray($driver, 'timezones');
        $this->insertToIrTriggerJsonColumns(
            'res_timezones', 'id',
            'timezone_ids', 'timezones','array'
        );
    }

    public function country_id($driver)
    {
        $this->uuid('country_id')->nullable()->index();
        $this->jsonObject($driver, 'country');
        $this->insertToIrTriggerJsonColumns(
            'res_countries', 'id',
            'country_id', 'country','object'
        );
    }

    public function module_id($driver)
    {
        $this->uuid('module_id')->nullable()->index();
        $this->jsonObject($driver, 'module');
        $this->insertToIrTriggerJsonColumns(
            'res_modules', 'id',
            'module_id', 'module','object'
        );
    }

    public function group_id($driver)
    {
        $this->uuid('group_id')->nullable()->index();
        $this->jsonObject($driver, 'group');
        $this->insertToIrTriggerJsonColumns(
            'res_groups', 'id',
            'group_id', 'group','object'
        );
    }

    public function item_category_id($driver)
    {
        $this->uuid('item_category_id')->nullable()->index();
        $this->jsonObject($driver, 'item_category');
        $this->insertToIrTriggerJsonColumns(
            'inv_item_categories', 'id',
            'item_category_id', 'item_category','object'
        );
    }

    public function parent_id($driver, $has_complete_name = false)
    {
        $this->uuid('parent_id')->nullable()->index();
        $this->jsonObject($driver, 'parent');
        $this->text('parent_path')->nullable();
        if($has_complete_name){
            $this->text('complete_name')->nullable();
        }
        $this->insertToIrTriggerJsonColumns(
            $this->getTable(), 'id',
            'parent_id', 'parent','object'
        );
    }

    public function imagePhoto($name='photo')
    {
        $this->string('img_'.$name,255)->nullable();
    }

    public function imageLogo($name='logo')
    {
        $this->string('img_'.$name,255)->nullable();
    }

    public function emailAndPhone()
    {
        $this->string('email',255)->nullable();
        $this->string('phone',25)->nullable();
        $this->string('mobile',25)->nullable();
    }

    public function lat_lon()
    {
        $this->decimal('latitude', 10, 8)->nullable();
        $this->decimal('longitude', 11, 8)->nullable();
    }

    public function addressAndAdministrativeDivision($driver)
    {
        $this->country_id($driver);
        $this->uuid('state_id')->nullable()->index();
        $this->jsonObject($driver, 'state');
        $this->uuid('city_id')->nullable()->index();
        $this->jsonObject($driver, 'city');
        $this->uuid('sub_district_id')->nullable()->index();
        $this->jsonObject($driver, 'sub_district');
        $this->uuid('village_id')->nullable()->index();
        $this->jsonObject($driver, 'village');
        $this->jsonArray($driver, 'administrative_divisions');
        $this->text('address')->nullable();
        $this->text('address_line_2')->nullable();
        $this->string('postal_code')->nullable();
        $this->string('neighborhood_code')->nullable();
    }
}
