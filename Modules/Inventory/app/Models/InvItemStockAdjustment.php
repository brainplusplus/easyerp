<?php

namespace Modules\Inventory\Models;

use App\Casts\JsonObject;
use App\Traits\HasJsonColumns;
use App\Traits\HasTimestampsAndSoftDeletesAndUser;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Modules\Inventory\Observers\InvItemStockAdjustmentObserver;
use Modules\Inventory\Observers\InvItemStockScrapObserver;

/**
 * @property string $id
 * @property string $name
 */

#[ObservedBy([InvItemStockAdjustmentObserver::class])]
class InvItemStockAdjustment extends Model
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
        'branch_row' => JsonObject::class,
        'warehouse_row' => JsonObject::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }

    public function details(): HasMany
    {
        return $this->hasMany(InvItemStockAdjustmentDetail::class, 'inv_item_stock_adjustment_id');
    }
}
