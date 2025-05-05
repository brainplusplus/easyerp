<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\OrderedUuid;

class HrEducation extends Model
{
    use HasFactory, OrderedUuid;

    protected $table = 'hr_educations';

    protected $fillable = [
        'code',
        'name',
    ];
}
