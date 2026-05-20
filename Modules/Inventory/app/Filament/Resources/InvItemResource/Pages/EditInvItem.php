<?php

namespace Modules\Inventory\Filament\Resources\InvItemResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvItem extends EditRecord
{
    protected static string $resource = InvItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
