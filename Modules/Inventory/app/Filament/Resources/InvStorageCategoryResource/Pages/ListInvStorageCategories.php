<?php

namespace Modules\Inventory\Filament\Resources\InvStorageCategoryResource\Pages;

use Modules\Inventory\Filament\Resources\InvStorageCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvStorageCategories extends ListRecords
{
    protected static string $resource = InvStorageCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
