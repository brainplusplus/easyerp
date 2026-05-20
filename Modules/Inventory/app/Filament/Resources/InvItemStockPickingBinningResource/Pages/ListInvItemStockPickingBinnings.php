<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockPickingBinningResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockPickingBinningResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvItemStockPickingBinnings extends ListRecords
{
    protected static string $resource = InvItemStockPickingBinningResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
