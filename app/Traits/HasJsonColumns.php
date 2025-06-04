<?php

namespace App\Traits;

use App\Helpers\TenancyHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait HasJsonColumns
{
    use HasMetadataColumns;

    protected static array $jsonColumns = [];

    protected  array $excludeJsonSuffixs = ['_row', '_rows','created_name','updated_name','deleted_name'];

    protected  array $_includeJsonSuffixs = []; // add suffixs

    public function getIncludeJsonSuffixs(): array
    {
        return $this->_includeJsonSuffixs;
    }

    public static function getJsonColumns(): array
    {
        if (!empty(self::$jsonColumns)) {
            return self::$jsonColumns;
        }

        $metadata = self::getMetadataColumns();
//        dd($metadata);
        $driver = self::getDriverName();

        $allowedTypes = match ($driver) {
            'mysql' => ['json'],
            'pgsql' => ['json', 'jsonb'],
            default => [],
        };

        self::$jsonColumns = collect($metadata)
            ->filter(fn($meta) => in_array($meta['type'], $allowedTypes))
            ->keys()
            ->toArray();

        return self::$jsonColumns;
    }

    public function castJsonColumnsAsString(): void
    {
        foreach (self::getJsonColumns() as $column) {
            if (!array_key_exists($column, $this->attributes)) {
                continue;
            }

            $value = $this->attributes[$column];

            if (!is_null($value) && !is_string($value)) {
                $this->attributes[$column] = json_encode($value, JSON_UNESCAPED_UNICODE);
            }
            if($value == "null"){
                $this->attributes[$column] = null;
            }
        }
//        dd($this->attributes);
    }

    public function cleanUnknownAttributes(): void
    {
        $metadataColumns = array_keys(static::getMetadataColumns());

        //add company
        if(!isset($this->attributes['company_id'])) {
            $company = TenancyHelper::getCurrentCompany();
            $this->attributes['company_id'] = $company->id;
            $this->attributes['company_row'] = $company->toArrayJson();
        }

        foreach (array_keys($this->attributes) as $key) {
            if (!in_array($key, $metadataColumns)) {
                unset($this->attributes[$key]);
            }
        }
    }

    public function beforeSavingHasJsonColumns()
    {

    }

    public function afterSavingHasJsonColumns()
    {

    }

    public function toArrayJson()
    {
        $data = $this->toArray();

        $jsonSuffixs = array_diff($this->excludeJsonSuffixs, $this->getIncludeJsonSuffixs());

        foreach ($data as $key => $value) {
            if (Str::endsWith($key, $jsonSuffixs)) {
                unset($data[$key]);
            }
        }

        return $data;
    }

    protected static function bootHasJsonColumns(): void
    {
        static::saving(function (Model $model) {
            $model->beforeSavingHasJsonColumns();
            $model->cleanUnknownAttributes();
            $model->castJsonColumnsAsString();
            $model->afterSavingHasJsonColumns();
        });
    }
}
