<?php

namespace Modules\Inventory\Models;

use App\Casts\JsonObject;
use App\Traits\HasJsonColumns;
use App\Traits\HasParentPathCompleteName;
use App\Traits\HasTimestampsAndSoftDeletesAndUser;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
* @property string $parent_id
* @property string $parent
* @property string $parent_path
* @property string $complete_name
* @property string $code
* @property string $name
 */
class InvItemCategory extends Model
{
    use HasFactory, HasUuids, HasJsonColumns,  HasParentPathCompleteName, HasTimestampsAndSoftDeletesAndUser;
    /**
     * @var array
     */
//    protected $fillable = [
//        'id',
//        'name',
//        'department'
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
