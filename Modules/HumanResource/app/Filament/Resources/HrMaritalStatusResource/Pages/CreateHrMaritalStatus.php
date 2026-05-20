<?php

namespace Modules\HumanResource\Filament\Resources\HrMaritalStatusResource\Pages;

use Modules\HumanResource\Filament\Resources\HrMaritalStatusResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateHrMaritalStatus extends CreateRecord
{
    protected static string $resource = HrMaritalStatusResource::class;

    protected function getRedirectUrl(): string
    {
        // Redirect to the view page of the updated record
        return $this->getResource()::getUrl('index');
    }
}
