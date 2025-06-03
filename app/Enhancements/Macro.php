<?php

namespace App\Enhancements;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Macro
{
    public static function boot(){
        self::toArrayJson();
    }

    public static function toArrayJson(){
        Collection::macro('toArrayJson', function () {
            /** @var \Illuminate\Support\Collection $this */
            return $this->map(function ($item) {
                if (is_array($item)) {
                    $data = $item;
                } elseif (is_object($item) && method_exists($item, 'toArray')) {
                    $data = $item->toArray();
                } else {
                    return $item;
                }

                foreach ($data as $key => $value) {
                    if (Str::endsWith($key, ['_row', '_rows','created_name','updated_name','deleted_name'])) {
                        unset($data[$key]);
                    }
                }

                return $data;
            })->values()->all();
        });
    }
}
