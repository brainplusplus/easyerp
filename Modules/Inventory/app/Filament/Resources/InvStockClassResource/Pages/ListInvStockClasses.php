<?php

namespace Modules\Inventory\Filament\Resources\InvStockClassResource\Pages;

use Modules\Inventory\Filament\Resources\InvStockClassResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvStockClasses extends ListRecords
{
    protected static string $resource = InvStockClassResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
