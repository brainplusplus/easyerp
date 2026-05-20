<?php

namespace Modules\HumanResource\Filament\Resources\HrEmployeeGradeResource\Pages;

use Modules\HumanResource\Filament\Resources\HrEmployeeGradeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHrEmployeeGrades extends ListRecords
{
    protected static string $resource = HrEmployeeGradeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
