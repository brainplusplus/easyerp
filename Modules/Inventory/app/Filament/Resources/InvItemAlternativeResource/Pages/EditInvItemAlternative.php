<?php

namespace Modules\Inventory\Filament\Resources\InvItemAlternativeResource\Pages;

use Modules\Inventory\Filament\Resources\InvItemAlternativeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvItemAlternative extends EditRecord
{
    protected static string $resource = InvItemAlternativeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
