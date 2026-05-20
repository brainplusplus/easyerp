<?php

namespace Modules\HumanResource\Filament\Resources\HrReligionResource\Pages;

use Modules\HumanResource\Filament\Resources\HrReligionResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateHrReligion extends CreateRecord
{
    protected static string $resource = HrReligionResource::class;

    protected function getRedirectUrl(): string
    {
        // Redirect to the view page of the updated record
        return $this->getResource()::getUrl('index');
    }
}
