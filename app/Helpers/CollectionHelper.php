<?php

namespace App\Helpers;

class CollectionHelper
{
    public static function transformArraysKeyMappingWithArrayValue($arrayA, $arrayB) {
        $newArray = [];

        foreach ($arrayA as $key => $value) {
            // Tukar key menjadi value dan value menjadi key
            $newKey = $value;
            $newValue = isset($arrayB[$key]) ? $arrayB[$key] : 0;

            $newArray[$newKey] = $newValue;
        }

        return $newArray;
    }
}
