<?php

namespace Modules\Purchasing\Filament\Resources\PchPurchaseOrderResource\Pages;

use Modules\Purchasing\Filament\Resources\PchPurchaseOrderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPchPurchaseOrder extends EditRecord
{
    protected static string $resource = PchPurchaseOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
