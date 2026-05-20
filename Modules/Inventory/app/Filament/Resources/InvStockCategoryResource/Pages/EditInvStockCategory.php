<?php

namespace Modules\Inventory\Filament\Resources\InvStockCategoryResource\Pages;

use Modules\Inventory\Filament\Resources\InvStockCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvStockCategory extends EditRecord
{
    protected static string $resource = InvStockCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
