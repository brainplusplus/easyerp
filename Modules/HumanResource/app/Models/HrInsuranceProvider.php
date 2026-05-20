<?php

namespace Modules\HumanResource\Models;

use App\Traits\HasJsonColumns;
use App\Traits\HasTimestampsAndSoftDeletesAndUser;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
* @property string $type
* @property string $code
* @property string $name
* @property string $notes
 */
class HrInsuranceProvider extends Model
{
    use HasFactory, HasUuids, HasJsonColumns, HasTimestampsAndSoftDeletesAndUser;

    /**
     * @var array
     */
//    protected $fillable = [
//        'id',
//        'type',
//        'code',
//        'name',
//        'notes'
//    ];

    protected $guarded = []; // Semua atribut boleh diisi massal





}
