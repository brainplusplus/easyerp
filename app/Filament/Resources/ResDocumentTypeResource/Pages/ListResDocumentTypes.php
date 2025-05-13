<?php

namespace App\Filament\Resources\ResDocumentTypeResource\Pages;

use App\Filament\Resources\ResDocumentTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListResDocumentTypes extends ListRecords
{
    protected static string $resource = ResDocumentTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
