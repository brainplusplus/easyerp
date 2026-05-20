<?php

namespace Modules\Inventory\Filament\Resources\InvLocationResource\Pages;

use Modules\Inventory\Filament\Resources\InvLocationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvLocation extends EditRecord
{
    protected static string $resource = InvLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
