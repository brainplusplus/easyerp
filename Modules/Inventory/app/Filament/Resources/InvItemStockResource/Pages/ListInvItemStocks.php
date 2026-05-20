<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvItemStocks extends ListRecords
{
    protected static string $resource = InvItemStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
