<?php

namespace App\Traits;
use App\Helpers\StringHelper;
use Illuminate\Support\Str;

trait FromCompanyIdCodeUuid {
    protected static function boot() {
        parent::boot();
        static::creating(function ($model) {
            $model->id = StringHelper::GenerateUUIDFromNamespaceAndString($model->getTable(), $model->company_id.".".$model->code);
        });
    }
    public function getIncrementing(): bool {
        return false;
    }
    public function getKeyType(): string {
        return 'string';
    }
}
