<?php

namespace App\Filament\Resources\ResAdministrativeDivisionResource\Pages;

use App\Filament\Resources\ResAdministrativeDivisionResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewResAdministrativeDivision extends ViewRecord
{
    protected static string $resource = ResAdministrativeDivisionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
