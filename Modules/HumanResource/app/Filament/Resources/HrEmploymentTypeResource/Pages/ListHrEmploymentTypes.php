<?php

namespace Modules\HumanResource\Filament\Resources\HrEmploymentTypeResource\Pages;

use Modules\HumanResource\Filament\Resources\HrEmploymentTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHrEmploymentTypes extends ListRecords
{
    protected static string $resource = HrEmploymentTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
