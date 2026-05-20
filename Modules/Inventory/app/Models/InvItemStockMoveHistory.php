<?php

namespace Modules\Inventory\Models;

use App\Casts\JsonObject;
use App\Traits\HasJsonColumns;
use App\Traits\HasTimestampsAndSoftDeletesAndUser;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Modules\Inventory\Observers\InvItemStockMoveHistoryObserver;

/**
 * @property string $id
* @property string $name
 */

#[ObservedBy([InvItemStockMoveHistoryObserver::class])]
class InvItemStockMoveHistory extends Model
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
        'branch_row' => JsonObject::class,
        'destination_branch_row' => JsonObject::class,
        'warehouse_row' => JsonObject::class,
        'destination_warehouse_row' => JsonObject::class,
        'location_row' => JsonObject::class,
        'destination_location_row' => JsonObject::class,
        'item_row' => JsonObject::class,
        'uom_row' => JsonObject::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }




}
