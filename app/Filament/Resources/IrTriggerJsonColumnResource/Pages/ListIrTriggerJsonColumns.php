<?php

namespace App\Filament\Resources\IrTriggerJsonColumnResource\Pages;

use App\Filament\Resources\IrTriggerJsonColumnResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListIrTriggerJsonColumns extends ListRecords
{
    protected static string $resource = IrTriggerJsonColumnResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
