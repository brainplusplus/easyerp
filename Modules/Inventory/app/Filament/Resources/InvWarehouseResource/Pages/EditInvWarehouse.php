<?php

namespace Modules\Inventory\Filament\Resources\InvWarehouseResource\Pages;

use Modules\Inventory\Filament\Resources\InvWarehouseResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvWarehouse extends EditRecord
{
    protected static string $resource = InvWarehouseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
