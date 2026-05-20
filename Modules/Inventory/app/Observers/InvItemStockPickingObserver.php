<?php

namespace Modules\Inventory\Observers;

use App\Helpers\AlertHelper;
use App\Helpers\TenancyHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\Inventory\Helpers\ItemStockHelper;
use Modules\Inventory\Models\InvItemStock;
use Modules\Inventory\Models\InvItemStockAdjustment;
use Modules\Inventory\Models\InvItemStockAdjustmentDetail;
use Modules\Inventory\Models\InvItemStockLocation;
use Modules\Inventory\Models\InvItemStockMoveHistory;
use Modules\Inventory\Models\InvItemStockPicking;
use Modules\Inventory\Models\InvItemStockPickingDestination;
use Modules\Inventory\Models\InvItemStockPickingManifest;
use Modules\Inventory\Models\InvItemStockPickingSource;
use Modules\Inventory\Models\InvItemStockScrap;
use Modules\Inventory\Models\InvItemStockScrapDetail;
use Modules\Inventory\Models\InvLocation;
use Modules\Inventory\Models\InvWarehouse;

class InvItemStockPickingObserver
{
    private $mapSubType = [
        'outgoing' => 'outgoing',
        'incoming' => 'incoming',
        'warehouse_transfer' => 'Warehouse Transfer',
        'warehouse_request' => 'Warehouse Request',
    ];

    private $mapTypeState = [
        'draft' => 'Draft',
        'approved' => 'Approved',
        'picking' => 'Picking',
        'deliver' => 'Deliver',
        'receive' => 'Receive',
        'binning' => 'Binning',
        'done' => 'Done',
        'cancel' => 'Cancel',
    ];

    public function saving(InvItemStockPicking $record): void
    {
        $warehouseId = $record->warehouse_id;
        $warehouse = InvWarehouse::find($warehouseId);
        if ($warehouse) {
            $record->branch_id = $warehouse->branch_id;
            $record->branch_row = $warehouse->branch_row;
        }
        $manifests = $record->manifests;
        foreach ($manifests as $manifest) {
            $this->savingManifest($record, $manifest);
        }
        $sources = $record->sources;
        foreach ($sources as $source) {
            $this->savingSource($record, $source);
        }
        $destinations = $record->destinations;
        foreach ($destinations as $destination) {
            $this->savingDestination($record, $destination);
        }
    }

    public function savingManifest(InvItemStockPicking $parent, InvItemStockPickingManifest $record): void
    {
        $record->branch_id = $parent->branch_id;
        $record->branch_row = $parent->branch_row;
    }

    public function savingSource(InvItemStockPicking $parent, InvItemStockPickingSource $record): void
    {
        $record->branch_id = $parent->branch_id;
        $record->branch_row = $parent->branch_row;
    }

    public function savingDestination(InvItemStockPicking $parent, InvItemStockPickingDestination $record): void
    {
        $record->branch_id = $parent->branch_id;
        $record->branch_row = $parent->branch_row;
    }

    public function updated(InvItemStockPicking $record): void
    {
        $oldState = $record->getOriginal('state');
        $newState = $record->state;

        // hanya proses jika transisi ke 'done'
        if ($newState === 'draft' || $newState === 'cancel') {
            return;
        }

        try {
            if ($newState === 'approved') {
                $isOutstanding = $this->updatedManifestStockApproved($record);
                if($oldState !== 'approved'){
                    $this->updatedApproved($record);
                }
                InvItemStockPicking::withoutEvents(function () use ($record, $isOutstanding) {
                    $record->updateQuietly([
                        'sub_state' => $isOutstanding ? 'outstanding' : 'ok',
                    ]);
                });
            } else if ($oldState === 'picking' && $newState === 'picking') {
                $this->updatedPicking($record);
            } else if ($oldState === 'deliver' && $newState === 'deliver') {
                $this->updatedDeliver($record);
            } else if ($oldState === 'receive' && $newState === 'receive') {
                $this->updatedReceive($record);
            } else if ($oldState === 'binning' && $newState === 'binning') {
                $this->updatedBinning($record);
            } else if ($oldState === 'done' && $newState === 'done') {
                $this->updatedDone($record);
            }
        } catch (\Throwable $e) {
            AlertHelper::error($e->getMessage());
            dd($e->getMessage());
        }
    }

    public function updatedManifestStockApproved(InvItemStockPicking $record) : bool
    {
        $isOutstanding = false;
        $manifests = $record->manifests;
        foreach ($manifests as $manifest) {
            //jika item reserved maka proses, selain itu abaikan karena bukan stok item
            if ($manifest->is_item_reserved) {
                // ambil semua informasi item stock
                $itemStock = ItemStockHelper::getStockFromItemStockLocation(
                    $record->company_id,
                    $manifest->item_id,
                    $record->warehouse_id
                );

                $qty = $manifest->qty;

                $manifest->qty_on_hand = $itemStock->qtyOnHand;
                $manifest->qty_free_to_use = $itemStock->qtyFreeToUse;
                $manifest->qty_outgoing = $itemStock->qtyOutgoing;
                $manifest->qty_incoming = $itemStock->qtyIncoming;
                $manifest->qty_qty_on_hand_diff = $manifest->qty_on_hand - $qty;
                $manifest->qty_qty_free_to_use_diff = $manifest->qty_free_to_use - $qty;
                $manifest->state = "approved";

                if($manifest->qty_qty_free_to_use_diff < 0) {
                    $isOutstanding = true;
                    $manifest->sub_state = "outstanding";
                } else{
                    $manifest->sub_state = "ok";
                }
                $manifest->save();
            }
        }
        return $isOutstanding;
    }

    public function updatedApproved(InvItemStockPicking $record): void
    {
        $isOutstanding = false;
        $manifests = $record->manifests;
        foreach ($manifests as $manifest) {
            //jika item reserved maka proses, selain itu abaikan karena bukan stok item
            if ($manifest->is_item_reserved) {
                //
                $stockPickingVirtualLocation = InvLocation::query()
                    ->where('company_id', $record->company_id)
                    ->where('type',  $record->sub_type)
                    ->first();



                // ambil semua informasi item stock location
                $itemStockLocation = ItemStockHelper::getStockLocationFromMoveHistory(
                    $record->company_id,
                    $manifest->item_id,
                    $record->location_id
                );

                $onHandAfter = $itemStockLocation->qtyOnHand - $manifest->qty;
                $freeToUseAfter = max($onHandAfter - $itemStockLocation->qtyOutgoing, 0);

                InvItemStockMoveHistory::create([
                    'type' => $record->sub_type,
                    'type_state' => 'approved',
                    'company_id' => $record->company_id,
                    'company_row' => $record->company_row,
                    'branch_id' => $record->branch_id,
                    'branch_row' => $record->branch_row,
                    'destination_branch_id' => $record->branch_id,
                    'destination_branch_row' => $record->branch_row,
//                    'destination_branch_id' => $desinationBranchId,
//                    'destination_branch_row' => $destinationBranchRow,
                    'warehouse_id' => $record->warehouse_id,
                    'warehouse_row' => $record->warehouse_row,
                    'destination_warehouse_id' => $record->warehouse_id,
                    'destination_warehouse_row' => $record->warehouse_row,
//                    'destination_warehouse_id' => $destinationWarehouseId,
//                    'destination_warehouse_row' => $destinationWarehouseRow,
                    'location_id' => $record->location_id,
                    'location_row' => $record->location_row,
                    'destination_location_id' => $stockPickingVirtualLocation->id, // atau bisa ubah jika perlu
                    'destination_location_row' => $stockPickingVirtualLocation->toArrayJson(),
                    'item_id' => $manifest->item_id,
                    'item_row' => $manifest->item_row,
                    'uom_id' => $manifest->uom_id,
                    'uom_row' => $manifest->uom_row,
                    'partnerable_type' => null,
                    'partnerable_id' => null,
                    'moveable_type' => InvItemStockPicking::class,
                    'moveable_id' => $record->id,
                    'moveable_no' => $record->code,
                    'detail_moveable_type' => $manifest::class,
                    'detail_moveable_id' => $manifest->id,
                    'name' => $this->mapSubType[$record->sub_type] . ' ' . $this->mapTypeState['approved'] . ' #' . $record->id,
                    'reference' => $record->code,
                    'state' => 'outgoing',
                    'process_datetime' => Carbon::now(),
                    'done_datetime' => Carbon::now(),
                    'before_qty_on_hand' => $itemStockLocation->qtyOnHand,
                    'before_qty_free_to_use' => $itemStockLocation->qtyFreeToUse,
                    'before_qty_outgoing' => $itemStockLocation->qtyOutgoing,
                    'before_qty_incoming' => $itemStockLocation->qtyIncoming,
                    'qty' => $manifest->qty,
                    'qty_product' => $manifest->qty,
                    'qty_product_uom' => $manifest->qty,
                    'after_qty_on_hand' => $onHandAfter,
                    'after_qty_free_to_use' => $freeToUseAfter,
                    'after_qty_outgoing' => $itemStockLocation->qtyOutgoing,
                    'after_qty_incoming' => $itemStockLocation->qtyIncoming,
                    'add_fields' => $record->add_fields ?? [],
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ]);
            }
        }
    }

    public function updatedPicking(InvItemStockPicking $record): void
    {

    }

    public function updatedDeliver(InvItemStockPicking $record): void
    {

    }

    public function updatedReceive(InvItemStockPicking $record): void
    {

    }

    public function updatedBinning(InvItemStockPicking $record): void
    {

    }

    public function updatedDone(InvItemStockPicking $record): void
    {

    }
}
