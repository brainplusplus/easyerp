<?php

namespace Modules\HumanResource\Models;

use App\Traits\HasJsonColumns;
use App\Traits\HasTimestampsAndSoftDeletesAndUser;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
* @property string $code
* @property string $name
* @property string $aliases
 */
class HrDegree extends Model
{
    use HasFactory, HasUuids, HasJsonColumns, HasTimestampsAndSoftDeletesAndUser;

    /**
     * @var array
     */
//    protected $fillable = [
//        'id',
//        'code',
//        'name',
//        'aliases'
//    ];

    protected $guarded = []; // Semua atribut boleh diisi massal

}
