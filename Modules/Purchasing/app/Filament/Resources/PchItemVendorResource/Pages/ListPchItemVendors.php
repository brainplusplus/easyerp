<?php

namespace Modules\Purchasing\Filament\Resources\PchItemVendorResource\Pages;

use Modules\Purchasing\Filament\Resources\PchItemVendorResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPchItemVendors extends ListRecords
{
    protected static string $resource = PchItemVendorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
