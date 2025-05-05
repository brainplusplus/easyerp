<?php

namespace App\Filament\Resources\HrWorkingTypeResource\Pages;

use App\Filament\Resources\HrWorkingTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHrWorkingType extends EditRecord
{
    protected static string $resource = HrWorkingTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
