<?php

namespace Modules\HumanResource\Models;

use App\Casts\JsonObject;
use App\Traits\HasJsonColumns;
use App\Traits\HasTimestampsAndSoftDeletesAndUser;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
* @property string $name
 */
class HrSkill extends Model
{
    use HasFactory, HasUuids, HasJsonColumns, HasTimestampsAndSoftDeletesAndUser;
    /**
     * @var array
     */
//    protected $fillable = [
//        'id',
//        'name'
//    ];


    protected $guarded = []; // Semua atribut boleh diisi massal

    protected $casts = [
        'skill_type_row' => JsonObject::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }



}
