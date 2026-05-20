<?php

namespace Modules\Inventory\Observers;
use App\Helpers\AlertHelper;
use App\Helpers\TenancyHelper;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Modules\Inventory\Models\InvItemStock;
use Modules\Inventory\Models\InvItemStockAdjustment;
use Modules\Inventory\Models\InvItemStockAdjustmentDetail;
use Modules\Inventory\Models\InvItemStockLocation;
use Modules\Inventory\Models\InvItemStockMoveHistory;
use Modules\Inventory\Models\InvItemStockScrap;
use Modules\Inventory\Models\InvItemStockScrapDetail;
use Modules\Inventory\Models\InvLocation;
use Modules\Inventory\Models\InvWarehouse;

class InvItemStockScrapObserver
{
    public function saving(InvItemStockScrap $record): void
    {
        $warehouseId = $record->warehouse_id;
        $warehouse = InvWarehouse::find($warehouseId);
        if ($warehouse) {
            $record->branch_id = $warehouse->branch_id;
            $record->branch_row = $warehouse->branch_row;
        }
        $details = $record->details;
        foreach ($details as $detail) {
            $this->savingDetail($detail);
        }
    }

    public function savingDetail(InvItemStockScrapDetail $record): void
    {
        $locationId = $record->location_id;
        if (!empty($locationId)) {
            $location = InvLocation::find($locationId);
            if ($location) {
                $warehouseId = $location->warehouse_id;
                $warehouse = InvWarehouse::find($warehouseId);
                if ($warehouse) {
                    $record->branch_id = $warehouse->branch_id;
                    $record->branch_row = $warehouse->branch_row;
                }
                $record->warehouse_id = $location->warehouse_id;
                $record->warehouse_row = $location->warehouse_row;
            }
        }
        $qty = $record->qty;
        $itemId = $record->item_id;
        $company = TenancyHelper::getCurrentCompany();
        $invStockLocation = InvItemStockLocation::where('company_id', $company->id)
            ->where('location_id', $locationId)
            ->where('item_id', $itemId)
            ->first();
        if ($invStockLocation) {
            $qty_diff = $qty - $invStockLocation->qty_on_hand;
//            $qty_free_to_use = ($qty - $invStockLocation->qty_free_to_use) <= 0 ? 0 : ($qty - $invStockLocation->qty_free_to_use);
            $record->qty_difference = $qty_diff;

            $record->qty_on_hand = $invStockLocation->qty_on_hand;
            $record->qty_free_to_use = $invStockLocation->qty_free_to_use;
            $record->qty_incoming = $invStockLocation->qty_incoming;
            $record->qty_outgoing = $invStockLocation->qty_outgoing;
        } else {
            $record->qty_on_hand = 0;
            $record->qty_free_to_use = 0;
            $record->qty_incoming = 0;
            $record->qty_outgoing = 0;
            $record->qty_difference = $qty;
        }
    }

    public function updated(InvItemStockScrap $record): void
    {
        $originalState = $record->getOriginal('state');
        $newState = $record->state;

        // hanya proses jika transisi ke 'done'
        if ($originalState === 'done' || $newState !== 'done') {
            return;
        }

        try {

            $details = $record->details;
            foreach ($details as $detail) {
//                dd('updated 3');
                $this->updatedDetail($record, $detail);
            }
        } catch (\Throwable $e) {
            dd($e->getMessage());
            AlertHelper::error($e->getMessage());
        }
    }

    public function updatedDetail(InvItemStockScrap $parent, InvItemStockScrapDetail $record): void
    {
        $qty = (float)$record->qty;
        $companyId = $record->company_id;
        $branchId = $record->branch_id;
        $warehouseId = $record->warehouse_id;
        $locationId = $record->location_id;
        $itemId = $record->item_id;

        $invStockLocation = InvItemStockLocation::where('company_id', $companyId)
            ->where('location_id', $locationId)
            ->where('item_id', $itemId)
            ->first();
        if ($invStockLocation) {
            $qty_diff =  $invStockLocation->qty_on_hand - $qty;
        } else {
//            $qty_diff = - $qty;
            $qty_diff = $qty;
        }
        // Buat move history
        //stock adjusment virtual location
        $stokScrapLocation = InvLocation::query()
            ->where('company_id', $record->company_id)
            ->where('type','inventory')
            ->where('is_scrap_location', true)
            ->first();

        $branchId = $record->branch_id;
        $branchRow = $record->branch_row;

//        $desinationBranchId = null;
//        $destinationBranchRow = null;
        $desinationBranchId = $record->branch_id;
        $destinationBranchRow = $record->branch_row;

        $warehouseId = $record->warehouse_id;
        $warehouseRow = $record->warehouse_row;

//        $destinationWarehouseId = null;
//        $destinationWarehouseRow = null;
        $destinationWarehouseId = $record->warehouse_id;
        $destinationWarehouseRow = $record->warehouse_row;

        $locationId = $record->location_id;
        $locationRow = $record->location_row;
        $destinationLocationId = $stokScrapLocation->id;
        $destinationLocationRow = $stokScrapLocation->toArrayJson();


        // semua move done masuk ke on_hand
        $onHand = InvItemStockMoveHistory::query()
            ->where('company_id', $companyId)
            ->where('destination_location_id', $record->location_id)
            ->where('item_id', $itemId)
            ->where('state', 'done')
            ->sum('qty');

        $out = InvItemStockMoveHistory::query()
            ->where('company_id', $companyId)
            ->where('location_id', $record->location_id)
            ->where('item_id', $itemId)
            ->where('state', 'done')
            ->sum('qty');

        // semua move belum done ke destination jadi incoming
        $incoming = InvItemStockMoveHistory::query()
            ->where('company_id', $companyId)
            ->where('destination_location_id', $record->location_id)
            ->where('item_id', $itemId)
            ->where('state', '!=', 'done')
            ->sum('qty');

        // semua move belum done dari source jadi outgoing
        $outgoing = InvItemStockMoveHistory::query()
            ->where('company_id', $companyId)
            ->where('location_id', $record->location_id)
            ->where('item_id', $itemId)
            ->where('state', '!=', 'done')
            ->sum('qty');


        //on_hand = on_hand - out
        $onHand = $onHand - $out;
        // free_to_use = max(on_hand - outgoing, 0)
        $freeToUse = max($onHand - $outgoing, 0);

        $onHandAfter = $onHand - $qty;
        $freeToUseAfter = max($onHandAfter - $outgoing, 0);


        InvItemStockMoveHistory::create([
            'type' => 'scrap',
            'type_state' => 'done',
            'company_id' => $record->company_id,
            'company_row' => $record->company_row,
            'branch_id' => $branchId,
            'branch_row' => $branchRow,
            'destination_branch_id' => $desinationBranchId,
            'destination_branch_row' => $destinationBranchRow,
            'warehouse_id' => $warehouseId,
            'warehouse_row' => $warehouseRow,
            'destination_warehouse_id' => $destinationWarehouseId,
            'destination_warehouse_row' => $destinationWarehouseRow,
            'location_id' => $locationId,
            'location_row' => $locationRow,
            'destination_location_id' => $destinationLocationId, // atau bisa ubah jika perlu
            'destination_location_row' => $destinationLocationRow,
            'item_id' => $record->item_id,
            'item_row' => $record->item_row,
            'uom_id' => $record->uom_id,
            'uom_row' => $record->uom_row,
            'partnerable_type' => null,
            'partnerable_id' => null,
            'moveable_type' => InvItemStockScrap::class,
            'moveable_id' => $record->inv_item_stock_scrap_id,
            'moveable_no' => $parent->code,
            'detail_moveable_type' => $record::class,
            'detail_moveable_id' => $record->id,
            'name' => 'Scrap #' . $record->id,
            'reference' => $parent->code,
            'state' => 'done',
            'process_datetime' => Carbon::now(),
            'done_datetime' => Carbon::now(),
            'before_qty_on_hand' => $onHand,
            'before_qty_free_to_use' => $freeToUse,
            'before_qty_outgoing' => $outgoing,
            'before_qty_incoming' => $incoming,
            'qty' => $qty,
            'qty_product' => $qty,
            'qty_product_uom' => $qty,
            'after_qty_on_hand' => $onHandAfter,
            'after_qty_free_to_use' => $freeToUseAfter,
            'after_qty_outgoing' => $outgoing,
            'after_qty_incoming' => $incoming,
            'add_fields' => $record->add_fields ?? [],
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);
        // Update difference & datetime tanpa trigger loop
        InvItemStockScrapDetail::withoutEvents(function () use ($record, $qty_diff) {
            $record->updateQuietly([
                'qty_difference' => $qty_diff,
            ]);
        });
    }

    public function savingOld(InvItemStockScrap $record): void
    {
        $locationId = $record->location_id;
        if(!empty($locationId)) {
            $location = InvLocation::find($locationId);
            if($location) {
                $warehouseId = $location->warehouse_id;
                $warehouse = InvWarehouse::find($warehouseId);
                if($warehouse) {
                    $record->branch_id = $warehouse->branch_id;
                    $record->branch_row = $warehouse->branch_row;
                }
                $record->warehouse_id = $location->warehouse_id;
                $record->warehouse_row = $location->warehouse_row;
            }
        }
    }
    public function updatedOld(InvItemStockScrap $record): void
    {
        // hanya tangani transisi state -> 'done'
        $originalState = $record->getOriginal('state');
        $newState = $record->state;

        if ($originalState === 'done' || $newState !== 'done') {
            return;
        }

        $qty = $record->qty;

        $companyId = TenancyHelper::getCurrentCompany()->id;
        $branchId = $record->branch_id;
        $warehouseId = $record->warehouse_id;
        $locationId = $record->location_id;          // sumber
        $recordLocationId = $record->scrap_location_id; // tujuan scrap
        $itemId = $record->item_id;
        $uomId = $record->uom_id;

        // Ambil inv_item_stocks (per warehouse + item) dengan lock
        $invStock = InvItemStock::where('company_id', $companyId)
            ->where('branch_id', $branchId)
            ->where('warehouse_id', $warehouseId)
            ->where('item_id', $itemId)
            ->lockForUpdate()
            ->first();

        if (! $invStock) {
            throw new ModelNotFoundException("InvItemStock not found for item {$itemId} in warehouse {$warehouseId}");
        }

        // Ambil inv_item_stock_locations (per location + item) dengan lock
        $invStockLocation = InvItemStockLocation::where('company_id', $companyId)
            ->where('branch_id', $branchId)
            ->where('warehouse_id', $warehouseId)
            ->where('location_id', $locationId)
            ->where('item_id', $itemId)
            ->lockForUpdate()
            ->first();

        if (! $invStockLocation) {
            throw new ModelNotFoundException("InvItemStockLocation not found for item {$itemId} in location {$locationId}");
        }

        // Validasi kecukupan stok (overall & lokasi)
        $onHandOverall = (float) $invStock->qty_on_hand;
        $onHandLocation = (float) $invStockLocation->qty_on_hand;

        $errors = [];
        if ($qty > $onHandOverall) {
            $errors[] = "Not enough overall stock: requested {$qty}, available {$onHandOverall}";
        }
        if ($qty > $onHandLocation) {
            $errors[] = "Not enough stock in location {$locationId}: requested {$qty}, available {$onHandLocation}";
        }

        if (! empty($errors)) {
            DB::rollBack();
            // lempar exception agar update awal dianggap gagal di caller
            throw new \RuntimeException(implode('; ', $errors));
        }

        // Kurangi stok di inv_item_stocks
        // Gunakan decrement (Eloquent) untuk atomicity pada kolom numeric
        $invStock->decrement('qty_on_hand', $qty);

        // update qty_free_to_use (jangan negatif)
        $invStock->qty_free_to_use = max(0, (float)$invStock->qty_free_to_use - $qty);
        $invStock->save();

        // Kurangi stok di inv_item_stock_locations
        $invStockLocation->decrement('qty_on_hand', $qty);
        $invStockLocation->qty_free_to_use = max(0, (float)$invStockLocation->qty_free_to_use - $qty);
        $invStockLocation->save();

        // Buat move history: sumber -> scrap location
        $location = InvLocation::query()
            ->where('company_id', $record->company_id)
            ->where('type','inventory')
            ->where('is_scrap_location', true)
            ->first();
        InvItemStockMoveHistory::create([
            'company_id'            => $record->company_id,
            'company_row'           => $record->company_row,
            'branch_id'             => $record->branch_id,
            'branch_row'            => $record->branch_row,
            'warehouse_id'          => $record->warehouse_id,
            'warehouse_row'         => $record->warehouse_row,
            'location_id'           => $record->location_id,
            'location_row'          => $record->location_row,
            'destination_location_id' => $location->id, // atau bisa ubah jika perlu
            'destination_location_row' => $location->toArrayJson(),
            'item_id'          => $record->item_id,
            'item_row'         => $record->item_row,
            'uom_id'                => $record->uom_id,
            'uom_row'               => $record->uom_row,
            'partnerable_type'          => null,
            'partnerable_id'            => null,
            'moveable_type'             => $record::class,
            'moveable_id'               => $record->id,
            'detail_moveable_type' => $record::class,
            'detail_moveable_id' => $record->id,
            'name'                      => 'Scrap #' . $record->id,
            'reference'                 => 'Auto from scrap',
            'state'                     => 'done',
            'process_datetime'          => now(),
            'qty'                       => $record->qty,
            'qty_product'               => $record->qty,
            'qty_product_uom'           => $record->qty,
            'add_fields'                => $record->add_fields ?? [],
            'created_by'                => auth()->id(),
            'updated_by'                => auth()->id(),
        ]);

        // set done_datetime tanpa memicu event updated lagi
        if (empty($record->done_datetime)) {
            // tanpa memicu event untuk menghindari loop
            InvItemStockScrap::withoutEvents(function () use ($record) {
                $record->updateQuietly(['done_datetime' => Carbon::now()]);
            });
        }
    }
}
