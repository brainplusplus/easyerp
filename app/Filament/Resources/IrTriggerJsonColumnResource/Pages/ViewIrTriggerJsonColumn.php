<?php

namespace App\Filament\Resources\IrTriggerJsonColumnResource\Pages;

use App\Filament\Resources\IrTriggerJsonColumnResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewIrTriggerJsonColumn extends ViewRecord
{
    protected static string $resource = IrTriggerJsonColumnResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
