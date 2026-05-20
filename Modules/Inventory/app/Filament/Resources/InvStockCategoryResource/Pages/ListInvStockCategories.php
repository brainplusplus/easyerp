<?php

namespace Modules\Inventory\Filament\Resources\InvStockCategoryResource\Pages;

use Modules\Inventory\Filament\Resources\InvStockCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvStockCategories extends ListRecords
{
    protected static string $resource = InvStockCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
