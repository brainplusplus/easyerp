<?php

namespace Modules\Marketing\Filament\Resources\UtmMediumResource\Pages;

use Modules\Marketing\Filament\Resources\UtmMediumResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateUtmMedium extends CreateRecord
{
    protected static string $resource = UtmMediumResource::class;

    protected function getRedirectUrl(): string
    {
        // Redirect to the view page of the updated record
        return $this->getResource()::getUrl('index');
    }
}
