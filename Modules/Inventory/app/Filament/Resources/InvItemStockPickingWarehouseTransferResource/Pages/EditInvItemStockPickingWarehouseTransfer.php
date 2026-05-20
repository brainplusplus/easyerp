<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockPickingWarehouseTransferResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockPickingWarehouseTransferResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvItemStockPickingWarehouseTransfer extends EditRecord
{
    protected static string $resource = InvItemStockPickingWarehouseTransferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
