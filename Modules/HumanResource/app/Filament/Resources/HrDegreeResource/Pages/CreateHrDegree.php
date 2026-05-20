<?php

namespace Modules\HumanResource\Filament\Resources\HrDegreeResource\Pages;

use Modules\HumanResource\Filament\Resources\HrDegreeResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateHrDegree extends CreateRecord
{
    protected static string $resource = HrDegreeResource::class;

    protected function getRedirectUrl(): string
    {
        // Redirect to the view page of the updated record
        return $this->getResource()::getUrl('index');
    }
}
