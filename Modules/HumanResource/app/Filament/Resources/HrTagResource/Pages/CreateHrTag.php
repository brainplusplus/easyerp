<?php

namespace Modules\HumanResource\Filament\Resources\HrTagResource\Pages;

use Modules\HumanResource\Filament\Resources\HrTagResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateHrTag extends CreateRecord
{
    protected static string $resource = HrTagResource::class;

    protected function getRedirectUrl(): string
    {
        // Redirect to the view page of the updated record
        return $this->getResource()::getUrl('index');
    }
}
