<?php

namespace App\Filament\Resources\ResAdministrativeDivisionResource\Pages;

use App\Filament\Resources\ResAdministrativeDivisionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListResAdministrativeDivisions extends ListRecords
{
    protected static string $resource = ResAdministrativeDivisionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
