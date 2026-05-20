<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockPickingResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockPickingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvItemStockPicking extends EditRecord
{
    protected static string $resource = InvItemStockPickingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
