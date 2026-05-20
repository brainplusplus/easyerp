<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockResource\Pages;

use Illuminate\Support\Str;
use Modules\Inventory\Filament\Resources\InvItemStockResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Modules\Inventory\Models\InvItemStock;
use Modules\Inventory\Models\InvItemStockMoveHistory;
use Modules\Inventory\Models\InvLocation;

class CreateInvItemStock extends CreateRecord
{
    protected static string $resource = InvItemStockResource::class;

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        // Cek berdasarkan item_type_row_id + location_row_id
        $record = InvItemStock::query()
            ->where('item_id', $data['item_id'])
            ->where('location_id', $data['location_id'])
            ->first();
//        if (!$record) {
//            InvItemStock::create($data);
//            $record->fill($data);
//            $record->save();
//            return $record;
//        }
        if (!$record) {
            InvItemStock::create($data);
        }
        $record = InvItemStock::query()
            ->where('item_id', $data['item_id'])
            ->where('location_id', $data['location_id'])
            ->first();
        $record->qty_free_to_use = $record->qty_on_hand - $record->qty_outgoing;
        $record->save();
        return $record;
    }
    protected function afterCreate(): void
    {
        $record = $this->record; // Record yang baru disimpan
        $location = InvLocation::query()
            ->where('company_id', $record->company_id)
            ->where('type','inventory')
            ->where('is_scrap_location', false)
            ->first();
        InvItemStockMoveHistory::create([
            'company_id'            => $record->company_id,
            'company_row'           => $record->company_row,
            'branch_id'             => $record->branch_id,
            'branch_row'            => $record->branch_row,
            'warehouse_id'          => $record->warehouse_id,
            'warehouse_row'         => $record->warehouse_row,
            'location_id'           => $location->id,
            'location_row'          => $location->toArrayJson(),
            'destination_location_id' => $record->location_id, // atau bisa ubah jika perlu
            'destination_location_row' => $record->location_row,
            'item_id'          => $record->item_id,
            'item_row'         => $record->item_row,
            'uom_id'                => $record->uom_id,
            'uom_row'               => $record->uom_row,
            'partnerable_type'          => null,
            'partnerable_id'            => null,
            'moveable_type'             => $record::class,
            'moveable_id'               => $record->id,
            'name'                      => 'Adjustment #' . $record->id,
            'reference'                 => 'Auto from stock adjustment',
            'state'                     => 'done',
            'process_datetime'          => now(),
            'qty'                       => $record->qty_on_hand,
            'qty_product'               => $record->qty_on_hand,
            'qty_product_uom'           => $record->qty_on_hand,
            'add_fields'                => $record->add_fields ?? [],
            'created_by'                => auth()->id(),
            'updated_by'                => auth()->id(),
        ]);
    }
}
