<?php

namespace Modules\Recruitment\Filament\Resources\RecStageStatusResource\Pages;

use Modules\Recruitment\Filament\Resources\RecStageStatusResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateRecStageStatus extends CreateRecord
{
    protected static string $resource = RecStageStatusResource::class;

    protected function getRedirectUrl(): string
    {
        // Redirect to the view page of the updated record
        return $this->getResource()::getUrl('index');
    }
}
