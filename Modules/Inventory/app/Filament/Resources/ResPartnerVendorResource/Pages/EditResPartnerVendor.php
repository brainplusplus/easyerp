<?php

namespace Modules\Inventory\Filament\Resources\ResPartnerVendorResource\Pages;

use Modules\Inventory\Filament\Resources\ResPartnerVendorResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResPartnerVendor extends EditRecord
{
    protected static string $resource = ResPartnerVendorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
