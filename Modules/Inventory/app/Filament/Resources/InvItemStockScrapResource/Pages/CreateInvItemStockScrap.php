<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockScrapResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockScrapResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Modules\Inventory\Models\InvItemStockMoveHistory;
use Modules\Inventory\Models\InvLocation;

class CreateInvItemStockScrap extends CreateRecord
{
    protected static string $resource = InvItemStockScrapResource::class;
    protected function afterCreate222(): void
    {
        $record = $this->record; // Record yang baru disimpan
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
    }
}
