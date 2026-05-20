<?php

namespace Modules\Inventory\Observers;

use Modules\Inventory\Helpers\ItemStockHelper;
use Modules\Inventory\Models\InvItemStock;
use Modules\Inventory\Models\InvItemStockAdjustment;
use Modules\Inventory\Models\InvItemStockLocation;
use Modules\Inventory\Models\InvItemStockMoveHistory;
use Modules\Inventory\Models\InvLocation;

class InvItemStockMoveHistoryObserver
{
    public function saved(InvItemStockMoveHistory $record): void
    {
        // Recalculate untuk source location
        if ($record->location_id) {
            $this->recalculateLocation(
                $record->company_id,
                $record->company_row,
                $record->branch_id,
                $record->branch_row,
                $record->warehouse_id,
                $record->warehouse_row,
                $record->location_id,
                $record->location_row,
                $record->item_id,
                $record->item_row
            );
        }

        // Recalculate untuk destination location
        if ($record->destination_location_id) {
            $this->recalculateLocation(
                $record->company_id,
                $record->company_row,
                $record->destination_branch_id,
                $record->destination_branch_row,
                $record->destination_warehouse_id,
                $record->destination_warehouse_row,
                $record->destination_location_id,
                $record->destination_location_row,
                $record->item_id,
                $record->item_row,
            );
        }
    }
    protected function recalculateLocation(
        $companyId, $companyRow,
        $branchId, $branchRow,
        $warehouseId, $warehouseRow,
        $locationId, $locationRow,
        $itemId, $itemRow)
    {
        $itemStockLocation = ItemStockHelper::getStockLocationFromMoveHistory(
            $companyId, $itemId, $locationId
        );

        // cari atau buat stock_location
        $stockLocation = InvItemStockLocation::query()
            ->where('company_id', $companyId)
            ->where('location_id', $locationId)
            ->where('item_id', $itemId)
            ->first();

        if (! $stockLocation) {
            $stockLocation = new InvItemStockLocation();
            $stockLocation->company_id = $companyId;
            $stockLocation->company_row = $companyRow;
            $stockLocation->branch_id = $branchId;
            $stockLocation->branch_row = $branchRow;
            $stockLocation->warehouse_id = $warehouseId;
            $stockLocation->warehouse_row = $warehouseRow;
            $stockLocation->location_id = $locationId;
            $stockLocation->location_row = $locationRow;
            $stockLocation->item_id = $itemId;
            $stockLocation->item_row = $itemRow;
        }

        $stockLocation->qty_on_hand     = $itemStockLocation->qtyOnHand;
        $stockLocation->qty_free_to_use = $itemStockLocation->qtyFreeToUse;
        $stockLocation->qty_incoming    = $itemStockLocation->qtyIncoming;
        $stockLocation->qty_outgoing    = $itemStockLocation->qtyOutgoing;

        $stockLocation->save();
    }
    public function savedOld(InvItemStockMoveHistory $record): void
    {
        $type = $record->type;
        $state = $record->state;
        $qty = (float) $record->qty;
        $companyId = $record->company_id;
        $sourceBranchId = $record->branch_id;
        $destinationBranchId = $record->destination_branch_id;
        $sourceWarehouseId = $record->warehouse_id;
        $destinationWarehouseId = $record->destination_warehouse_id;
        $sourceLocationId = $record->location_id;
        $destinationLocationId = $record->destination_location_id;
        $itemId = $record->item_id;


        //sourcenya adalah virtual stock adjustment
        $sourceLocation = InvLocation::find($sourceLocationId);
        $destinationLocation = InvLocation::find($destinationLocationId);

        $invStockSource = InvItemStock::where('company_id', $companyId)
            ->where('warehouse_id', $sourceWarehouseId)
            ->where('item_id', $itemId)
            ->first();

        $invStockSourceLocation = InvItemStockLocation::where('company_id', $companyId)
            ->where('location_id', $sourceLocationId)
            ->where('item_id', $itemId)
            ->first();

        $invStockDestination = InvItemStock::where('company_id', $companyId)
            ->where('warehouse_id', $destinationWarehouseId)
            ->where('item_id', $itemId)
            ->first();

        $invStockDestinationLocation = InvItemStockLocation::where('company_id', $companyId)
            ->where('location_id', $destinationLocationId)
            ->where('item_id', $itemId)
            ->first();

        if($type == "adjusment") {
            //jika adjustment, berarti inv_item_stock tidak perlu ada virtual stock adjustment
        }
        else if($type == "scrap") {
            //jika scrap, berarti inv_item_stock tidak perlu ada virtual scrap
        }
        //type == move
        else{
//            if($invStockSource){
//                $qty_on_hand = $invStockSource->qty_on_hand;
//                $qty_free_to_use = $invStockSource->qty_free_to_use;
//                $qty_incoming = $invStockSource->qty_incoming;
//                $qty_outgoing = $invStockSource->qty_outgoing;
//
//                if($state == "done"){
//                    $qty_on_hand = $qty_on_hand - $qty;
//                    $qty_free_to_use = ($qty_free_to_use - $qty - $qty_outgoing) >= 0 ? ($qty_free_to_use - $qty - $qty_outgoing) : 0;
//                }
//                //jika in progress/confirmed
//                else{
//                    $qty_outgoing = $qty_outgoing + $qty;
//                    $qty_free_to_use = ($qty_on_hand - $qty_outgoing) >= 0 ? ($qty_on_hand - $qty_outgoing) : 0;
//                }
//                $invStockSource->qty_on_hand = $qty_on_hand;
//                $invStockSource->qty_free_to_use = $qty_free_to_use;
//                $invStockSource->qty_incoming = $qty_incoming;
//                $invStockSource->qty_outgoing = $qty_outgoing;
//                $invStockSource->save();
//            }
//            else{
//                $qty_on_hand = 0;
//                $qty_free_to_use = 0;
//                $qty_incoming = 0;
//                $qty_outgoing = 0;
//
//                if($state == "done"){
//                    $qty_on_hand = - $qty;
//                }
//                //jika in progress/confirmed
//                else{
//                    $qty_outgoing = $qty;
//                }
//                InvItemStock::create([
//                    'company_id' => $record->company_id,
//                    'company_row' => $record->company_row,
//                    'branch_id' => $record->branch_id,
//                    'branch_row' => $record->branch_row,
//                    'warehouse_id' => $record->warehouse_id,
//                    'warehouse_row' => $record->warehouse_row,
//                    'item_id' => $record->item_id,
//                    'item_row' => $record->item_row,
//                    'uom_id' => $record->uom_id,
//                    'uom_row' => $record->uom_row,
//                    'inventory_date' => now(),
//                    'in_date' => now(),
//                    'qty_on_hand' => $qty_on_hand,
//                    'qty_free_to_use' => $qty_free_to_use,
//                    'qty_incoming' => $qty_incoming,
//                    'qty_outgoing' => $qty_outgoing,
//                    'add_fields' => $record->add_fields ?? [],
//                    'created_by' => auth()->id(),
//                    'updated_by' => auth()->id(),
//                ]);
//            }
        }

//        if($invStockDestination){
//            $qty_on_hand = $invStockDestination->qty_on_hand;
//            $qty_free_to_use = $invStockDestination->qty_free_to_use;
//            $qty_incoming = $invStockDestination->qty_incoming;
//            $qty_outgoing = $invStockDestination->qty_outgoing;
//
//            if($state == "done"){
//                $qty_on_hand = $qty_on_hand + $qty;
//                $qty_free_to_use = ($qty_free_to_use + $qty - $qty_outgoing) >= 0 ? ($qty_free_to_use + $qty - $qty_outgoing) : 0;
//            }
//            //jika in progress/confirmed
//            else{
//                $qty_incoming = $qty_incoming + $qty;
//                $qty_free_to_use = ($qty_on_hand - $qty_outgoing) >= 0 ? ($qty_on_hand - $qty_outgoing) : 0;
//            }
//            $invStockDestination->qty_on_hand = $qty_on_hand;
//            $invStockDestination->qty_free_to_use = $qty_free_to_use;
//            $invStockDestination->qty_incoming = $qty_incoming;
//            $invStockDestination->qty_outgoing = $qty_outgoing;
//            $invStockDestination->save();
//        }else{
//            $qty_on_hand = 0;
//            $qty_free_to_use = 0;
//            $qty_incoming = 0;
//            $qty_outgoing = 0;
//
//            if($state == "done"){
//                $qty_on_hand = $qty;
//            }
//            //jika in progress/confirmed
//            else{
//                $qty_incoming = $qty;
//            }
//            InvItemStock::create([
//                'company_id' => $record->company_id,
//                'company_row' => $record->company_row,
//                'branch_id' => $record->destination_branch_id,
//                'branch_row' => $record->destination_branch_row,
//                'warehouse_id' => $record->destination_warehouse_id,
//                'warehouse_row' => $record->destination_warehouse_row,
//                'item_id' => $record->item_id,
//                'item_row' => $record->item_row,
//                'uom_id' => $record->uom_id,
//                'uom_row' => $record->uom_row,
//                'inventory_date' => now(),
//                'in_date' => now(),
//                'qty_on_hand' => $qty_on_hand,
//                'qty_free_to_use' => $qty_free_to_use,
//                'qty_incoming' => $qty_incoming,
//                'qty_outgoing' => $qty_outgoing,
//                'add_fields' => $record->add_fields ?? [],
//                'created_by' => auth()->id(),
//                'updated_by' => auth()->id(),
//            ]);
//        }

        //sourcenya adalah virtual stock adjustment, maka akan dikurangi qtynya
        if($invStockSourceLocation){
            $qty_on_hand = $invStockSourceLocation->qty_on_hand;
            $qty_free_to_use = $invStockSourceLocation->qty_free_to_use;
            $qty_incoming = $invStockSourceLocation->qty_incoming;
            $qty_outgoing = $invStockSourceLocation->qty_outgoing;

            if($state == "done"){
                $qty_on_hand = $qty_on_hand - $qty;
            }
            //jika in progress/confirmed
            else{
                $qty_outgoing = $qty_outgoing + $qty;
            }
            $qty_free_to_use = ($qty_on_hand - $qty_outgoing) >= 0 ? ($qty_on_hand - $qty_outgoing) : 0;

            $invStockSourceLocation->qty_on_hand = $qty_on_hand;
            $invStockSourceLocation->qty_free_to_use = $qty_free_to_use;
            $invStockSourceLocation->qty_incoming = $qty_incoming;
            $invStockSourceLocation->qty_outgoing = $qty_outgoing;
            $invStockSourceLocation->save();
        }else{
            $qty_on_hand = 0;
            $qty_free_to_use = 0;
            $qty_incoming = 0;
            $qty_outgoing = 0;

            if($state == "done"){
                $qty_on_hand = - $qty;
            }
            //jika in progress/confirmed
            else{
                $qty_outgoing = $qty;
            }
            $qty_free_to_use = ($qty_on_hand - $qty_outgoing) >= 0 ? ($qty_on_hand - $qty_outgoing) : 0;

            InvItemStockLocation::create([
                'company_id' => $record->company_id,
                'company_row' => $record->company_row,
                'branch_id' => $record->branch_id,
                'branch_row' => $record->branch_row,
                'warehouse_id' => $record->warehouse_id,
                'warehouse_row' => $record->warehouse_row,
                'location_id' => $record->location_id,
                'location_row' => $record->location_row,
                'item_id' => $record->item_id,
                'item_row' => $record->item_row,
                'uom_id' => $record->uom_id,
                'uom_row' => $record->uom_row,
                'inventory_date' => now(),
                'in_date' => now(),
                'qty_on_hand' => $qty_on_hand,
                'qty_free_to_use' => $qty_free_to_use,
                'qty_incoming' => $qty_incoming,
                'qty_outgoing' => $qty_outgoing,
                'add_fields' => $record->add_fields ?? [],
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);
        }

        if($invStockDestinationLocation){
            $qty_on_hand = $invStockDestinationLocation->qty_on_hand;
            $qty_free_to_use = $invStockDestinationLocation->qty_free_to_use;
            $qty_incoming = $invStockDestinationLocation->qty_incoming;
            $qty_outgoing = $invStockDestinationLocation->qty_outgoing;

            if($state == "done"){
                $qty_on_hand = $qty_on_hand + $qty;
            }
            //jika in progress/confirmed
            else{
                $qty_incoming = $qty_incoming + $qty;
            }
            $qty_free_to_use = ($qty_on_hand - $qty_outgoing) >= 0 ? ($qty_on_hand - $qty_outgoing) : 0;

            $invStockDestinationLocation->qty_on_hand = $qty_on_hand;
            $invStockDestinationLocation->qty_free_to_use = $qty_free_to_use;
            $invStockDestinationLocation->qty_incoming = $qty_incoming;
            $invStockDestinationLocation->qty_outgoing = $qty_outgoing;
            $invStockDestinationLocation->save();
        }else{
            $qty_on_hand = 0;
            $qty_free_to_use = 0;
            $qty_incoming = 0;
            $qty_outgoing = 0;

            if($state == "done"){
                $qty_on_hand = $qty;
            }
            //jika in progress/confirmed
            else{
                $qty_incoming = $qty;
            }
            $qty_free_to_use = ($qty_on_hand - $qty_outgoing) >= 0 ? ($qty_on_hand - $qty_outgoing) : 0;
            InvItemStockLocation::create([
                'company_id' => $record->company_id,
                'company_row' => $record->company_row,
                'branch_id' => $record->destination_branch_id,
                'branch_row' => $record->destination_branch_row,
                'warehouse_id' => $record->destination_warehouse_id,
                'warehouse_row' => $record->destination_warehouse_row,
                'location_id' => $record->destination_location_id,
                'location_row' => $record->destination_location_row,
                'item_id' => $record->item_id,
                'item_row' => $record->item_row,
                'uom_id' => $record->uom_id,
                'uom_row' => $record->uom_row,
                'inventory_date' => now(),
                'in_date' => now(),
                'qty_on_hand' => $qty_on_hand,
                'qty_free_to_use' => $qty_free_to_use,
                'qty_incoming' => $qty_incoming,
                'qty_outgoing' => $qty_outgoing,
                'add_fields' => $record->add_fields ?? [],
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);
        }


        //NOTES
        /*
         * Perlu ditambahkan ke ROB jika forecast di item stock sudah melewati qty_forecast_min
         */
    }
}
