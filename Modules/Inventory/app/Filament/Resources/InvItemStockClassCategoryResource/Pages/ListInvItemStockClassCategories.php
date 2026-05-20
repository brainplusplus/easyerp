<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockClassCategoryResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockClassCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvItemStockClassCategories extends ListRecords
{
    protected static string $resource = InvItemStockClassCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
