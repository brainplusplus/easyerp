<?php

namespace Modules\Inventory\Filament\Resources\InvBinLocationResource\Pages;

use Modules\Inventory\Filament\Resources\InvBinLocationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvBinLocation extends EditRecord
{
    protected static string $resource = InvBinLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
