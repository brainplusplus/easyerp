<?php

namespace Modules\Inventory\Filament\Resources\InvItemStockClassCategoryResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemStockClassCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvItemStockClassCategory extends EditRecord
{
    protected static string $resource = InvItemStockClassCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
