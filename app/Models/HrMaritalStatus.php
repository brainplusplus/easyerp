<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\OrderedUuid;

class HrMaritalStatus extends Model
{
    use HasFactory, OrderedUuid;

    protected $fillable = [
        'code',
        'name',
    ];
}
