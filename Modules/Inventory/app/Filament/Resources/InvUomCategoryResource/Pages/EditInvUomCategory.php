<?php

namespace Modules\Inventory\Filament\Resources\InvUomCategoryResource\Pages;

use Modules\Inventory\Filament\Resources\InvUomCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvUomCategory extends EditRecord
{
    protected static string $resource = InvUomCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
