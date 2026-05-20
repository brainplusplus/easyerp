<?php

namespace Modules\Inventory\Filament\Resources\InvItemAttributeResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemAttributeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvItemAttribute extends EditRecord
{
    protected static string $resource = InvItemAttributeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
