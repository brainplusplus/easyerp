<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class JsonArray implements CastsAttributes
{
    /**
     * Cast the given value.
     *
     * @param array<string, mixed> $attributes
     * @return array<string, mixed>
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): array
    {
        if(false){
            if($value == null) return [];
            $val = json_decode($value, true);
//        $val = json_decode($value);
//        var_dump($value);
//        var_dump($val);
//        dd($val);
            return $val;
        }else{
            $array = json_decode($value, true) ?? [];

            // Konversi ke array of object (stdClass)
            return array_map(function ($item) {
                return (object) $item;
            }, $array);
        }

    }

    /**
     * Prepare the given value for storage.
     *
     * @param array<string, mixed> $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): string
    {
        if($value === null) {
            return json_encode([], JSON_UNESCAPED_UNICODE);
        }
        else if (is_array($value) || is_object($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE);
        } else {
            return $value;
        }
//        return json_encode($value);
    }
}
