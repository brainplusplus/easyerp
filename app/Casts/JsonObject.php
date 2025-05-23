<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;

class JsonObject implements CastsAttributes
{
    /**
     * Cast the given value.
     *
     * @param array<string, mixed> $attributes
     * @return array<string, mixed>
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): null|\stdClass|array
    {

        if(true) {
            $val = json_decode($value, true);
//            dd($val);
            return $val == null ? [] : (array) $val;
        }else{
            $decoded = json_decode($value, true);
            return is_array($decoded) ? (object) $decoded : null;
        }
    }

    /**
     * Prepare the given value for storage.
     *
     * @param array<string, mixed> $attributes
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): string
    {
        if(false) {
            if($value === null) {
                return '{}';
            }
            else if (is_array($value)) {
                return json_encode($value, JSON_UNESCAPED_UNICODE);
            } else {
                return $value;
            }
        }else{
            if (is_object($value)) {
                $value = (array) $value;
            }

            return json_encode($value, JSON_UNESCAPED_UNICODE);
        }

//        return json_encode($value);
    }
}
