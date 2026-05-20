<?php

namespace Modules\HumanResource\Filament\Resources\HrDepartmentResource\Pages;

use Modules\HumanResource\Filament\Resources\HrDepartmentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHrDepartments extends ListRecords
{
    protected static string $resource = HrDepartmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
