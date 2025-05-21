<?php

namespace App\Helpers;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ArrayHelper
{
    public static function isSingleArray($data): bool
    {
        return is_array($data) &&
            !collect($data)->first(fn($item) => is_array($item));
    }

    public static function isMultiArray($data): bool
    {
        return is_array($data) &&
            collect($data)->contains(fn($item) => is_array($item));
    }

    public static function isStrictMultiArray($data): bool
    {
        return is_array($data) &&
            count($data) > 0 &&
            collect($data)->every(fn($item) => is_array($item));
    }

    public static function cleanUnknownAttributes($data, array $columns)
    {
        if (self::isStrictMultiArray($data)) {
            return collect($data)
                ->map(fn($item) => array_intersect_key($item, array_flip($columns)))
                ->all();
        }

        if (self::isSingleArray($data)) {
            return array_intersect_key($data, array_flip($columns));
        }

        return $data;
    }

    public static function cleanUnknownAttributesFromTable($data, $table)
    {
        return self::cleanUnknownAttributes($data, DB::getSchemaBuilder()->getColumnListing($table));
    }
}
