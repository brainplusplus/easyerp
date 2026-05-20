<?php

namespace Modules\Purchasing\Filament\Resources\PchItemVendorResource\Pages;

use Modules\Purchasing\Filament\Resources\PchItemVendorResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPchItemVendor extends EditRecord
{
    protected static string $resource = PchItemVendorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
