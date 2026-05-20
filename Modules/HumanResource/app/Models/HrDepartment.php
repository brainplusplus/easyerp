<?php

namespace Modules\HumanResource\Models;

use App\Casts\JsonObject;
use App\Traits\HasJsonColumns;
use App\Traits\HasParentPathCompleteName;
use App\Traits\OrderedUuid;
use App\Traits\HasTimestampsAndSoftDeletesAndUser;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
* @property string $company_id
* @property string $name
* @property string $parent_id
 */
class HrDepartment extends Model
{
    use HasFactory, OrderedUuid, HasParentPathCompleteName, HasJsonColumns, HasTimestampsAndSoftDeletesAndUser;

    /**
     * @var array
     */
//    protected $fillable = [
//        'id',
//        'company_id',
//        'name',
//        'parent_id'
//    ];

    protected $guarded = []; // Semua atribut boleh diisi massal

    protected $casts = [
        'company_row' => JsonObject::class,
        'parent_row' => JsonObject::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }
}
