<?php

namespace Modules\Inventory\Filament\Resources\InvUomResource\Pages;

use Modules\Inventory\Filament\Resources\InvUomResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvUom extends EditRecord
{
    protected static string $resource = InvUomResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
