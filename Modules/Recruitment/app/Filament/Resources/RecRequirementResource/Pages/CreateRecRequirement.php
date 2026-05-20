<?php

namespace Modules\Recruitment\Filament\Resources\RecRequirementResource\Pages;

use Modules\Recruitment\Filament\Resources\RecRequirementResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateRecRequirement extends CreateRecord
{
    protected static string $resource = RecRequirementResource::class;

    protected function getRedirectUrl(): string
    {
        // Redirect to the view page of the updated record
        return $this->getResource()::getUrl('index');
    }
}
