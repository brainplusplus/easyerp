<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockPickingWarehouseRequestResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockPickingWarehouseRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvItemStockPickingWarehouseRequests extends ListRecords
{
    protected static string $resource = InvItemStockPickingWarehouseRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
