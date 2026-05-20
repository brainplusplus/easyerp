<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockPickingIssuingResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockPickingIssuingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvItemStockPickingIssuings extends ListRecords
{
    protected static string $resource = InvItemStockPickingIssuingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
