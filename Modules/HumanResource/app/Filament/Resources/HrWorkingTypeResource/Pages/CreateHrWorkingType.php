<?php

namespace Modules\HumanResource\Filament\Resources\HrWorkingTypeResource\Pages;

use Modules\HumanResource\Filament\Resources\HrWorkingTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateHrWorkingType extends CreateRecord
{
    protected static string $resource = HrWorkingTypeResource::class;

    protected function getRedirectUrl(): string
    {
        // Redirect to the view page of the updated record
        return $this->getResource()::getUrl('index');
    }
}
