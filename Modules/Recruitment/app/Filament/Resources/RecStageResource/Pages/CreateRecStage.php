<?php

namespace Modules\Recruitment\Filament\Resources\RecStageResource\Pages;

use Modules\Recruitment\Filament\Resources\RecStageResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateRecStage extends CreateRecord
{
    protected static string $resource = RecStageResource::class;

    protected function getRedirectUrl(): string
    {
        // Redirect to the view page of the updated record
        return $this->getResource()::getUrl('index');
    }
}
