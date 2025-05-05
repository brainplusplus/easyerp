<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;

trait Orderable
{
    public static function bootOrderable()
    {
        static::creating(function (Model $model) {
            $model->setOrderNumber();
        });

        static::deleted(function (Model $model) {
            $model->reorder();
        });
    }

    protected function setOrderNumber()
    {
        if (is_null($this->order_number)) {
            $this->order_number = static::max('order_number') + 1;
        }
    }

    protected function reorder()
    {
        $items = static::orderBy('order_number')->get();
        $order = 1;
        foreach ($items as $item) {
            $item->order_number = $order++;
            $item->saveQuietly();
        }
    }
}
