<?php

namespace Modules\HumanResource\Filament\Resources\HrDepartmentResource\Pages;

use Modules\HumanResource\Filament\Resources\HrDepartmentResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateHrDepartment extends CreateRecord
{
    protected static string $resource = HrDepartmentResource::class;

    protected function getRedirectUrl(): string
    {
        // Redirect to the view page of the updated record
        return $this->getResource()::getUrl('index');
    }
}
