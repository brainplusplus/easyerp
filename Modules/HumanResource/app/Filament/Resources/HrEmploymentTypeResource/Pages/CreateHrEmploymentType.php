<?php

namespace Modules\HumanResource\Filament\Resources\HrEmploymentTypeResource\Pages;

use Modules\HumanResource\Filament\Resources\HrEmploymentTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateHrEmploymentType extends CreateRecord
{
    protected static string $resource = HrEmploymentTypeResource::class;

    protected function getRedirectUrl(): string
    {
        // Redirect to the view page of the updated record
        return $this->getResource()::getUrl('index');
    }
}
