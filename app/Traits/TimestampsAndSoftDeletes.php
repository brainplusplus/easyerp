<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\SoftDeletes;

trait TimestampsAndSoftDeletes
{
    use SoftDeletes;
    public $timestamps = true;
}
