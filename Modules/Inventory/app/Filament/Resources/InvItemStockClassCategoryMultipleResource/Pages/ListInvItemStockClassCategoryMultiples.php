<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockClassCategoryMultipleResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockClassCategoryMultipleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvItemStockClassCategoryMultiples extends ListRecords
{
    protected static string $resource = InvItemStockClassCategoryMultipleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
