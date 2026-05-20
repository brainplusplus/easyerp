<?php

namespace Modules\Purchasing\Models;

use App\Casts\JsonArray;
use App\Casts\JsonObject;
use App\Traits\HasJsonColumns;
use App\Traits\HasParentPathCompleteName;
use App\Traits\HasTimestampsAndSoftDeletesAndUser;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Inventory\Models\InvItemStockPickingAdjustment;
use Modules\Inventory\Models\InvItemStockPickingLocation;
use Modules\Inventory\Models\InvItemStockPickingManifest;
use Modules\Inventory\Models\InvItemStockPickingReturn;
use Modules\Purchasing\Models\PchPurchaseOrderManifest;

/**
 * @property string $id
 */
class PchPurchaseOrder extends Model
{
    use HasFactory, HasUuids, HasJsonColumns, HasParentPathCompleteName, HasTimestampsAndSoftDeletesAndUser;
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
        'courier_row' => JsonObject::class,
        'warehouse_row' => JsonObject::class,
        'location_row' => JsonObject::class,
        'destination_warehouse_row' => JsonObject::class,
        'destination_location_row' => JsonObject::class,
        'add_fields' => JsonArray::class,
    ];

    protected function casts(): array
    {
        return $this->casts;
    }

    protected function getNameForCompleteName(){
        return $this->code;
    }
    protected function isUsingParentJson(){
        return false;
    }
    public function manifests(): HasMany
    {
        return $this->hasMany(PchPurchaseOrderManifest::class, 'purchase_order_id');
    }


    // morph relasi ke sumber dokumen (PO, Issuing, dll)
    public function documentable()
    {
        return $this->morphTo();
    }

}
