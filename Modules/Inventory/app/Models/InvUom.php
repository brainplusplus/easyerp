<?php

namespace Modules\Inventory\Models;

use App\Casts\JsonObject;
use App\Traits\HasJsonColumns;
use App\Traits\HasTimestampsAndSoftDeletesAndUser;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
* @property string $uom_category_id
* @property string $uom_category
* @property string $code
* @property string $name
* @property string $type
* @property string $factor
* @property string $rounding
* @property string $is_active
 */
class InvUom extends Model
{
    use HasFactory, HasUuids, HasJsonColumns, HasTimestampsAndSoftDeletesAndUser;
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
        'uom_category_row' => JsonObject::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }





}
