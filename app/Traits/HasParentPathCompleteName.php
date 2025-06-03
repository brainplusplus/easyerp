<?php

namespace App\Traits;

use Illuminate\Support\Str;

trait HasParentPathCompleteName
{
    public static function bootHasParentPathCompleteName()
    {
        static::saving(function ($model) {
            $parentModel = $model->getParentModel();

            // Set parent
            $model->parent = $parentModel
                ? $parentModel->toArrayJson()
                : [];
            if(empty($model->id) || !Str::isUuid($model->id)) {
                $model->id = (string)Str::uuid7();
            }

            $model->parent_path = $parentModel
                ? $parentModel->parent_path . '/' . $model->id
                : $model->id;
            // Set complete_name
            $model->complete_name = $parentModel
                ? $parentModel->complete_name . ' / ' . $model->name
                : $model->name;
        });
    }

    protected function getParentModel()
    {
        if (!$this->parent_id) {
            return null;
        }

        return static::find($this->parent_id);
    }
}
