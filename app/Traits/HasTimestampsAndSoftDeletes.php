<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\SoftDeletes;

trait HasTimestampsAndSoftDeletes
{
    use SoftDeletes;
    public $timestamps = true;
}
