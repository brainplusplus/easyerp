<?php

namespace Modules\Inventory\Observers;

use App\Helpers\TenancyHelper;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Modules\Inventory\Helpers\ItemStockHelper;
use Modules\Inventory\Models\InvItemStock;
use Modules\Inventory\Models\InvItemStockLocation;
use Modules\Inventory\Models\InvLocation;
use Modules\Inventory\Models\InvWarehouse;

class InvItemStockLocationObserver
{

    public function saved(InvItemStockLocation $record): void
    {
        $locationId = $record->location_id;
        $location = InvLocation::find($locationId);
        $company = TenancyHelper::getCurrentCompany();
        if ($location && $location->type == 'internal' && !empty($location->warehouse_id)) {
            $stockAdjusmentLocation = InvLocation::query()
                ->where('company_id', $company->id)
                ->where('type', 'inventory')
                ->where('is_scrap_location', false)
                ->first();

            $stokScrapLocation = InvLocation::query()
                ->where('company_id', $company->id)
                ->where('type', 'inventory')
                ->where('is_scrap_location', true)
                ->first();

            $exceptionLocations = [$stockAdjusmentLocation->id, $stokScrapLocation->id];
            // hitung ulang summary berdasarkan warehouse + item
            $summary = InvItemStockLocation::query()
                ->where('company_id', $company->id)
                ->where('warehouse_id', $record->warehouse_id)
                ->whereNotIn('location_id', $exceptionLocations)
                ->where('item_id', $record->item_id)
                ->selectRaw('
                SUM(qty_on_hand) as qty_on_hand,
                SUM(qty_free_to_use) as qty_free_to_use,
                SUM(qty_incoming) as qty_incoming,
                SUM(qty_outgoing) as qty_outgoing
            ')
                ->first();

            $stock = InvItemStock::query()
                ->where('company_id', $company->id)
                ->where('warehouse_id', $record->warehouse_id)
                ->where('item_id', $record->item_id)
                ->first();

            if (!$stock) {
                $stock = new InvItemStock();
                $stock->company_id = $record->company_id;
                $stock->company_row = $record->company_row;
                $stock->branch_id = $record->branch_id;
                $stock->branch_row = $record->branch_row;
                $stock->warehouse_id = $record->warehouse_id;
                $stock->warehouse_row = $record->warehouse_row;
                $stock->item_id = $record->item_id;
                $stock->item_row = $record->item_row;
                $stock->uom_id = $record->uom_id;
                $stock->uom_row = $record->uom_row;
                $stock->stock_category_id = $record->stock_category_id;
                $stock->stock_category_row = $record->stock_category_row;
                $stock->inventory_date = $record->in_date = now();
            }

            $stock->qty_on_hand = $summary ? $summary->qty_on_hand : 0;
            $stock->qty_incoming = $summary ? $summary->qty_incoming : 0;
            $stock->qty_outgoing = $summary ? $summary->qty_outgoing : 0;
            $stock->qty_free_to_use = max($stock->qty_on_hand - $stock->qty_incoming, 0);

            $stock->save();

        }
    }

    public function savedOld2(InvItemStockLocation $record): void
    {
        $company = TenancyHelper::getCurrentCompany();
        $itemId = $record->item_id;
        $allWarehouse = InvWarehouse::query()->get();
        foreach ($allWarehouse as $warehouse) {
            $summary = ItemStockHelper::getStockFromMoveHistory($company->id, $itemId, $warehouse->id);
            $stock = InvItemStock::query()
                ->where('company_id', $company->id)
                ->where('warehouse_id', $record->warehouse_id)
                ->where('item_id', $record->item_id)
                ->first();

            if (!$stock) {
                $stock = new InvItemStock();
                $stock->company_id = $record->company_id;
                $stock->company_row = $record->company_row;
                $stock->branch_id = $record->branch_id;
                $stock->branch_row = $record->branch_row;
                $stock->warehouse_id = $record->warehouse_id;
                $stock->warehouse_row = $record->warehouse_row;
                $stock->item_id = $record->item_id;
                $stock->item_row = $record->item_row;
                $stock->uom_id = $record->uom_id;
                $stock->uom_row = $record->uom_row;
                $stock->stock_category_id = $record->stock_category_id;
                $stock->stock_category_row = $record->stock_category_row;
                $stock->inventory_date = $record->in_date = Carbon::now();
            }

            $stock->qty_on_hand = $summary->qtyOnHand;
            $stock->qty_free_to_use = $summary->qtyFreeToUse;
            $stock->qty_incoming = $summary->qtyIncoming;
            $stock->qty_outgoing = $summary->qtyOutgoing;

            $stock->save();
        }
    }

    public function savedOld(InvItemStockLocation $record): void
    {
        $locationId = $record->location_id;
        $location = InvLocation::find($locationId);
        $company = TenancyHelper::getCurrentCompany();
        if ($location && $location->type == 'internal' && !empty($location->warehouse_id)) {
            // hitung ulang summary berdasarkan warehouse + item
            $summary = InvItemStockLocation::query()
                ->where('company_id', $company->id)
                ->where('warehouse_id', $record->warehouse_id)
                ->where('item_id', $record->item_id)
                ->selectRaw('
                SUM(qty_on_hand) as qty_on_hand,
                SUM(qty_free_to_use) as qty_free_to_use,
                SUM(qty_incoming) as qty_incoming,
                SUM(qty_outgoing) as qty_outgoing
            ')
                ->first();

            if ($summary) {
                $stock = InvItemStock::query()
                    ->where('company_id', $company->id)
                    ->where('warehouse_id', $record->warehouse_id)
                    ->where('item_id', $record->item_id)
                    ->first();

                if (!$stock) {
                    $stock = new InvItemStock();
                    $stock->company_id = $record->company_id;
                    $stock->company_row = $record->company_row;
                    $stock->branch_id = $record->branch_id;
                    $stock->branch_row = $record->branch_row;
                    $stock->warehouse_id = $record->warehouse_id;
                    $stock->warehouse_row = $record->warehouse_row;
                    $stock->item_id = $record->item_id;
                    $stock->item_row = $record->item_row;
                    $stock->uom_id = $record->uom_id;
                    $stock->uom_row = $record->uom_row;
                    $stock->stock_category_id = $record->stock_category_id;
                    $stock->stock_category_row = $record->stock_category_row;
                    $stock->inventory_date = $record->in_date = now();
                }

                $stock->qty_on_hand = $summary->qty_on_hand;
                $stock->qty_free_to_use = $summary->qty_free_to_use;
                $stock->qty_incoming = $summary->qty_incoming;
                $stock->qty_outgoing = $summary->qty_outgoing;

                $stock->save();
            }
        }
    }
}
