<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockPickingWarehouseTransferResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockPickingWarehouseTransferResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvItemStockPickingWarehouseTransfers extends ListRecords
{
    protected static string $resource = InvItemStockPickingWarehouseTransferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
