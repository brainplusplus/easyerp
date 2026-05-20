<?php

namespace Modules\Inventory\Filament\Resources\ResPartnerVendorCategoryResource\Pages;

use Modules\Inventory\Filament\Resources\ResPartnerVendorCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResPartnerVendorCategory extends EditRecord
{
    protected static string $resource = ResPartnerVendorCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
