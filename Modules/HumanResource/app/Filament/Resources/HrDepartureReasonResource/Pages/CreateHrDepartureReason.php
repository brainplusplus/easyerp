<?php

namespace Modules\HumanResource\Filament\Resources\HrDepartureReasonResource\Pages;

use Modules\HumanResource\Filament\Resources\HrDepartureReasonResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateHrDepartureReason extends CreateRecord
{
    protected static string $resource = HrDepartureReasonResource::class;

    protected function getRedirectUrl(): string
    {
        // Redirect to the view page of the updated record
        return $this->getResource()::getUrl('index');
    }
}
