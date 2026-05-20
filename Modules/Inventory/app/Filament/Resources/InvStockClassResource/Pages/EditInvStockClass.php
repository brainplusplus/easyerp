<?php

namespace Modules\Inventory\Filament\Resources\InvStockClassResource\Pages;

use Modules\Inventory\Filament\Resources\InvStockClassResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvStockClass extends EditRecord
{
    protected static string $resource = InvStockClassResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
