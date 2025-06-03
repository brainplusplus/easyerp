<?php

namespace App\Traits;
use App\Helpers\StringHelper;
use Illuminate\Support\Str;

trait FromFieldsForUuid {
    protected static function bootFromFieldsForUuid() {
        static::creating(function ($model) {
            $arr = $model->toArray();
            $keyIds = [];
            foreach($model->getFieldsForUuid() as $field) {
                $keyIds[] = $arr[$field];
            }
            $fields_for_uuid = implode(".",$keyIds);
            $model->id = StringHelper::GenerateUUIDFromNamespaceAndString($model->getTable(), $fields_for_uuid);
        });
    }
    public function getIncrementing(): bool {
        return false;
    }
    public function getKeyType(): string {
        return 'string';
    }

    public function getFieldsForUuid(): array {
        return $this->fields_for_uuid;
    }
}
