<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockAdjustmentResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockAdjustmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListInvItemStockAdjustments extends ListRecords
{
    protected static string $resource = InvItemStockAdjustmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
