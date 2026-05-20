<?php

namespace Modules\Inventory\Filament\Resources\InvBrandResource\Pages;

use Modules\Inventory\Filament\Resources\InvBrandResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvBrands extends ListRecords
{
    protected static string $resource = InvBrandResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
