<?php

namespace Modules\HumanResource\Filament\Resources\HrInsuranceProviderResource\Pages;

use Modules\HumanResource\Filament\Resources\HrInsuranceProviderResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateHrInsuranceProvider extends CreateRecord
{
    protected static string $resource = HrInsuranceProviderResource::class;

    protected function getRedirectUrl(): string
    {
        // Redirect to the view page of the updated record
        return $this->getResource()::getUrl('index');
    }
}
