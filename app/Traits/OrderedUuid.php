<?php

namespace App\Traits;
use Illuminate\Support\Str;

trait OrderedUuid {
    public static function bootOrderedUuid() {
        static::creating(function ($model) {
            if(empty($model->id) || !Str::isUuid($model->id)) {
                $model->id = (string)Str::uuid7();
            }
        });
    }
    public function getIncrementing(): bool {
        return false;
    }
    public function getKeyType(): string {
        return 'string';
    }
}
