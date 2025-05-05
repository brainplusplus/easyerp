<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
trait HasParentId
{
    protected static function bootHasParentId()
    {
        static::deleting(function (Model $jobCategory) {
            if ($jobCategory->children()->count() > 0) {
                throw new \Exception("Cannot delete a category that has children.");
            }
        });
    }
}
