<?php

namespace Modules\Purchasing\Filament\Resources\PchPurchaseOrderResource\Pages;

use Modules\Purchasing\Filament\Resources\PchPurchaseOrderResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPchPurchaseOrders extends ListRecords
{
    protected static string $resource = PchPurchaseOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
