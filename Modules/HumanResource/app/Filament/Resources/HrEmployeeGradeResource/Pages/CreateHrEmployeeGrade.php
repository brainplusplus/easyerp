<?php

namespace Modules\HumanResource\Filament\Resources\HrEmployeeGradeResource\Pages;

use Modules\HumanResource\Filament\Resources\HrEmployeeGradeResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateHrEmployeeGrade extends CreateRecord
{
    protected static string $resource = HrEmployeeGradeResource::class;

    protected function getRedirectUrl(): string
    {
        // Redirect to the view page of the updated record
        return $this->getResource()::getUrl('index');
    }
}
