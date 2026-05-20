<?php

namespace Modules\Inventory\Filament\Resources\InvItemCategoryResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvItemCategory extends EditRecord
{
    protected static string $resource = InvItemCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
