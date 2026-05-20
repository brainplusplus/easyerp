<?php

namespace Modules\Recruitment\Filament\Resources\ResDocumentTypeResource\Pages;

use Modules\Recruitment\Filament\Resources\ResDocumentTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewResDocumentType extends ViewRecord
{
    protected static string $resource = ResDocumentTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
