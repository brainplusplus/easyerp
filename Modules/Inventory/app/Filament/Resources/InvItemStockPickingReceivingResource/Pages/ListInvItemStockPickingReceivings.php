<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockPickingReceivingResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockPickingReceivingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvItemStockPickingReceivings extends ListRecords
{
    protected static string $resource = InvItemStockPickingReceivingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
