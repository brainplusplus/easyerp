<?php

namespace Modules\Marketing\Models;

use App\Traits\HasJsonColumns;
use App\Traits\HasTimestampsAndSoftDeletesAndUser;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
* @property string $code
* @property string $name
 */
class UtmMedium extends Model
{
    use HasFactory, HasUuids, HasJsonColumns, HasTimestampsAndSoftDeletesAndUser;

    /**
     * @var array
     */
    protected $table = 'utm_mediums';
    /**
     * @var array
     */
//    protected $fillable = [
//        'id',
//        'code',
//        'name',
//    ];

    protected $guarded = []; // Semua atribut boleh diisi massal






}
