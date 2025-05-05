<?php

namespace App\Filament\Resources\HrWorkingTypeResource\Pages;

use App\Filament\Resources\HrWorkingTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHrWorkingTypes extends ListRecords
{
    protected static string $resource = HrWorkingTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
