<?php

namespace Modules\Inventory\Filament\Resources\ResPartnerVendorCategoryResource\Pages;

use Modules\Inventory\Filament\Resources\ResPartnerVendorCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListResPartnerVendorCategories extends ListRecords
{
    protected static string $resource = ResPartnerVendorCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
