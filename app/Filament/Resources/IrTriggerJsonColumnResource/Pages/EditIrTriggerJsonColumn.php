<?php

namespace App\Filament\Resources\IrTriggerJsonColumnResource\Pages;

use App\Filament\Resources\IrTriggerJsonColumnResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIrTriggerJsonColumn extends EditRecord
{
    protected static string $resource = IrTriggerJsonColumnResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
