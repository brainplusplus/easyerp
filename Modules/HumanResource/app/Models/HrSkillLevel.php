<?php

namespace Modules\HumanResource\Models;

use App\Casts\JsonArray;
use App\Casts\JsonObject;
use App\Traits\HasJsonColumns;
use App\Traits\HasTimestampsAndSoftDeletesAndUser;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
* @property string $skill_type_id
* @property string $name
* @property string $progress
* @property string $is_default
 */
class HrSkillLevel extends Model
{
    use HasFactory, HasUuids, HasJsonColumns, HasTimestampsAndSoftDeletesAndUser;
    /**
     * @var array
     */
//    protected $fillable = [
//        'id',
//        'skill_type_id',
//        'name',
//        'progress',
//        'is_default'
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
