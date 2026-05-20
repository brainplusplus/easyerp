<?php

namespace Modules\Inventory\Models;

use App\Casts\JsonArray;
use App\Casts\JsonObject;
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
class InvItem extends Model
{
    /**
     * @var array
     */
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
        'uom_row' => JsonObject::class,
        'uom_category_row' => JsonObject::class,
        'item_type_row' => JsonObject::class,
        'item_alternative_row' => JsonObject::class,
        'vendors' => JsonArray::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }


    public function stockClassCategories()
    {
        return $this->hasMany(InvItemStockClassCategory::class, 'item_id');
    }


}
