<?php

namespace Modules\Inventory\Filament\Resources\ResPartnerVendorResource\Pages;

use Modules\Inventory\Filament\Resources\ResPartnerVendorResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListResPartnerVendors extends ListRecords
{
    protected static string $resource = ResPartnerVendorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
