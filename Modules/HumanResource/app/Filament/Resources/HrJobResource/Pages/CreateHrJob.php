<?php

namespace Modules\HumanResource\Filament\Resources\HrJobResource\Pages;

use Modules\HumanResource\Filament\Resources\HrJobResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateHrJob extends CreateRecord
{
    protected static string $resource = HrJobResource::class;

    protected function getRedirectUrl(): string
    {
        // Redirect to the view page of the updated record
        return $this->getResource()::getUrl('index');
    }
}
