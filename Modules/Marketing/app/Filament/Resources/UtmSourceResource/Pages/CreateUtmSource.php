<?php

namespace Modules\Marketing\Filament\Resources\UtmSourceResource\Pages;

use Modules\Marketing\Filament\Resources\UtmSourceResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateUtmSource extends CreateRecord
{
    protected static string $resource = UtmSourceResource::class;

    protected function getRedirectUrl(): string
    {
        // Redirect to the view page of the updated record
        return $this->getResource()::getUrl('index');
    }
}
