<?php

namespace Modules\Inventory\Filament\Resources\InvWarehouseResource\Pages;

use Modules\Inventory\Filament\Resources\InvWarehouseResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvWarehouses extends ListRecords
{
    protected static string $resource = InvWarehouseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
