<?php

namespace App\Filament\Resources\ResAdministrativeDivisionResource\Pages;

use App\Filament\Resources\ResAdministrativeDivisionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResAdministrativeDivision extends EditRecord
{
    protected static string $resource = ResAdministrativeDivisionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
