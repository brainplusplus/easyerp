<?php

namespace Modules\Inventory\Models;

use App\Casts\JsonArray;
use App\Casts\JsonObject;
use App\Traits\HasJsonColumns;
use App\Traits\HasParentPathCompleteName;
use App\Traits\HasTimestampsAndSoftDeletesAndUser;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Inventory\Observers\InvItemStockPickingObserver;
use Modules\Inventory\Observers\InvItemStockScrapObserver;

/**
 * @property string $id
* @property string $name
 */
#[ObservedBy([InvItemStockPickingObserver::class])]
class InvItemStockPicking extends Model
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
        return $this->hasMany(InvItemStockPickingManifest::class, 'picking_id');
    }

    public function sources(): HasMany
    {
        return $this->hasMany(InvItemStockPickingSource::class, 'picking_id');
    }

    public function destinations(): HasMany
    {
        return $this->hasMany(InvItemStockPickingDestination::class, 'picking_id');
    }

    public function locations(): HasMany
    {
        return $this->hasMany(InvItemStockPickingLocation::class, 'picking_id');
    }

    public function returns(): HasMany
    {
        return $this->hasMany(InvItemStockPickingReturn::class, 'picking_id');
    }

    public function adjustments(): HasMany
    {
        return $this->hasMany(InvItemStockPickingAdjustment::class, 'picking_id');
    }

    // morph relasi ke sumber dokumen (PO, Issuing, dll)
    public function documentable()
    {
        return $this->morphTo();
    }

    public function requestable()
    {
        return $this->morphTo();
    }


    public function approvalable()
    {
        return $this->morphTo();
    }

    public function pickingable()
    {
        return $this->morphTo();
    }

    public function issuable()
    {
        return $this->morphTo();
    }

    public function receivingable()
    {
        return $this->morphTo();
    }

    public function acquittable()
    {
        return $this->morphTo();
    }

}
