<?php

namespace Modules\HumanResource\Filament\Resources\HrWorkingTypeResource\Pages;

use Modules\HumanResource\Filament\Resources\HrWorkingTypeResource;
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
