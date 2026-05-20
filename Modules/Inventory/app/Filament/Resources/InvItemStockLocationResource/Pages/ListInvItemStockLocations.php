<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockLocationResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockLocationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvItemStockLocations extends ListRecords
{
    protected static string $resource = InvItemStockLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
