<?php

namespace Modules\Inventory\Helpers;

use Modules\Inventory\Models\InvItemStock;
use Modules\Inventory\Models\InvItemStockLocation;
use Modules\Inventory\Models\InvItemStockMoveHistory;
use Modules\Inventory\Models\InvLocation;
use Modules\Inventory\Objects\ItemStock;
use Modules\Inventory\Objects\ItemStockLocation;

class ItemStockHelper
{
    public static function getStockLocation($companyId, $itemId, $locationId): ItemStockLocation {
        $invItemStockLocation = InvItemStockLocation::query()
            ->where('company_id', $companyId)
            ->where('location_id', $locationId)
            ->where('item_id', $itemId)
            ->first();

        $itemStockLocation = new ItemStockLocation();
        $itemStockLocation->companyId = $companyId;
        $itemStockLocation->itemId = $itemId;
        $itemStockLocation->locationId = $locationId;
        $itemStockLocation->qtyOnHand = $invItemStockLocation ? $invItemStockLocation->qty_on_hand : 0;
        $itemStockLocation->qtyFreeToUse = $invItemStockLocation ? $invItemStockLocation->qty_free_to_use : 0;
        $itemStockLocation->qtyIncoming = $invItemStockLocation ? $invItemStockLocation->qty_incoming : 0;
        $itemStockLocation->qtyOutgoing = $invItemStockLocation ? $invItemStockLocation->qty_outgoing : 0;
        return $itemStockLocation;
    }
    public static function getStockLocationFromMoveHistory($companyId, $itemId, $locationId): ItemStockLocation {
        $stockAdjusmentLocation = InvLocation::query()
            ->where('company_id', $companyId)
            ->where('type', 'inventory')
            ->where('is_scrap_location', false)
            ->first();

        $stokScrapLocation = InvLocation::query()
            ->where('company_id', $companyId)
            ->where('type','inventory')
            ->where('is_scrap_location', true)
            ->first();

        $exceptionLocations = [$stockAdjusmentLocation->id, $stokScrapLocation->id];

        $onHand = InvItemStockMoveHistory::query()
            ->where('company_id', $companyId)
            ->where('destination_location_id', $locationId)
            ->whereNotIn('destination_location_id', $exceptionLocations)
            ->where('item_id', $itemId)
            ->where('state', 'done')
            ->sum('qty');

        $out = InvItemStockMoveHistory::query()
            ->where('company_id', $companyId)
            ->where('location_id', $locationId)
            ->whereNotIn('location_id', $exceptionLocations)
            ->where('item_id', $itemId)
            ->where('state', 'done')
            ->sum('qty');

        // semua move belum done ke destination jadi incoming
        $incoming = InvItemStockMoveHistory::query()
            ->where('company_id', $companyId)
            ->where('destination_location_id', $locationId)
            ->whereNotIn('destination_location_id', $exceptionLocations)
            ->where('item_id', $itemId)
            ->where('state', '!=', 'done')
            ->sum('qty');

        // semua move belum done dari source jadi outgoing
        $outgoing = InvItemStockMoveHistory::query()
            ->where('company_id', $companyId)
            ->where('location_id', $locationId)
            ->whereNotIn('location_id', $exceptionLocations)
            ->where('item_id', $itemId)
            ->where('state', '!=', 'done')
            ->sum('qty');

        //on_hand = on_hand - out
        $onHand = $onHand - $out;
        // free_to_use = max(on_hand - outgoing, 0)
        $freeToUse = max($onHand - $outgoing, 0);

        $itemStockLocation = new ItemStockLocation();
        $itemStockLocation->companyId = $companyId;
        $itemStockLocation->itemId = $itemId;
        $itemStockLocation->locationId = $locationId;
        $itemStockLocation->qtyOnHand = $onHand;
        $itemStockLocation->qtyFreeToUse = $freeToUse;
        $itemStockLocation->qtyIncoming = $incoming;
        $itemStockLocation->qtyOutgoing = $outgoing;
        return $itemStockLocation;
    }

    public static function getStock($companyId, $itemId, $warehouseId): ItemStock     {
        $invItemStock = InvItemStock::query()
            ->where('company_id', $companyId)
            ->where('warehouse_id', $warehouseId)
            ->where('item_id', $itemId)
            ->first();

        $itemStock = new ItemStock();
        $itemStock->companyId = $companyId;
        $itemStock->itemId = $itemId;
        $itemStock->warehouseId = $warehouseId;
        $itemStock->qtyOnHand = $invItemStock ? $invItemStock->qty_on_hand : 0;
        $itemStock->qtyFreeToUse = $invItemStock ? $invItemStock->qty_free_to_use : 0;
        $itemStock->qtyIncoming = $invItemStock ? $invItemStock->qty_incoming : 0;
        $itemStock->qtyOutgoing = $invItemStock ? $invItemStock->qty_outgoing : 0;
        return $itemStock;
    }

    public static function getStockFromMoveHistory($companyId, $itemId, $warehouseId): ItemStock     {
        $stockAdjusmentLocation = InvLocation::query()
            ->where('company_id', $companyId)
            ->where('type', 'inventory')
            ->where('is_scrap_location', false)
            ->first();

        $stokScrapLocation = InvLocation::query()
            ->where('company_id', $companyId)
            ->where('type','inventory')
            ->where('is_scrap_location', true)
            ->first();

        $exceptionLocations = [$stockAdjusmentLocation->id, $stokScrapLocation->id];

        $onHand = InvItemStockMoveHistory::query()
            ->where('company_id', $companyId)
            ->where('destination_warehouse_id', $warehouseId)
            ->whereNotIn('location_id', $exceptionLocations)
            ->whereNotIn('destination_location_id', $exceptionLocations)
            ->where('item_id', $itemId)
            ->where('state', 'done')
            ->sum('qty');

        $out = InvItemStockMoveHistory::query()
            ->where('company_id', $companyId)
            ->where('warehouse_id', $warehouseId)
            ->whereNotIn('location_id', $exceptionLocations)
            ->whereNotIn('destination_location_id', $exceptionLocations)
            ->where('item_id', $itemId)
            ->where('state', 'done')
            ->sum('qty');

        // semua move belum done ke destination jadi incoming
        $incoming = InvItemStockMoveHistory::query()
            ->where('company_id', $companyId)
            ->where('destination_warehouse_id', $warehouseId)
            ->whereNotIn('location_id', $exceptionLocations)
            ->whereNotIn('destination_location_id', $exceptionLocations)
            ->where('item_id', $itemId)
            ->where('state', '!=', 'done')
            ->sum('qty');

        // semua move belum done dari source jadi outgoing
        $outgoing = InvItemStockMoveHistory::query()
            ->where('company_id', $companyId)
            ->where('warehouse_id', $warehouseId)
            ->whereNotIn('location_id', $exceptionLocations)
            ->where('item_id', $itemId)
            ->where('state', '!=', 'done')
            ->sum('qty');

        //on_hand = on_hand - out
        $onHand = $onHand - $out;
        // free_to_use = max(on_hand - outgoing, 0)
        $freeToUse = max($onHand - $outgoing, 0);

        $itemStock = new ItemStock();
        $itemStock->companyId = $companyId;
        $itemStock->itemId = $itemId;
        $itemStock->warehouseId = $warehouseId;
        $itemStock->qtyOnHand = $onHand;
        $itemStock->qtyFreeToUse = $freeToUse;
        $itemStock->qtyIncoming = $incoming;
        $itemStock->qtyOutgoing = $outgoing;
        return $itemStock;
    }

    public static function getStockFromItemStockLocation($companyId, $itemId, $warehouseId): ItemStock     {
        $stockAdjusmentLocation = InvLocation::query()
            ->where('company_id', $companyId)
            ->where('type', 'inventory')
            ->where('is_scrap_location', false)
            ->first();

        $stokScrapLocation = InvLocation::query()
            ->where('company_id', $companyId)
            ->where('type','inventory')
            ->where('is_scrap_location', true)
            ->first();

        $exceptionLocations = [$stockAdjusmentLocation->id, $stokScrapLocation->id];

        $summary = InvItemStockLocation::query()
            ->where('company_id', $companyId)
            ->where('warehouse_id', $warehouseId)
            ->whereNotIn('location_id', $exceptionLocations)
            ->where('item_id', $itemId)
            ->selectRaw('
                SUM(qty_on_hand) as qty_on_hand,
                SUM(qty_free_to_use) as qty_free_to_use,
                SUM(qty_incoming) as qty_incoming,
                SUM(qty_outgoing) as qty_outgoing
            ')
            ->first();

        $itemStock = new ItemStock();
        $itemStock->companyId = $companyId;
        $itemStock->itemId = $itemId;
        $itemStock->warehouseId = $warehouseId;
        $itemStock->qtyOnHand = $summary ? $summary->qty_on_hand : 0;
        $itemStock->qtyIncoming = $summary ? $summary->qty_incoming : 0;
        $itemStock->qtyOutgoing = $summary ? $summary->qty_outgoing : 0;
        $itemStock->qtyFreeToUse = max($itemStock->qtyOnHand - $itemStock->qtyOutgoing, 0);
        return $itemStock;
    }
}
