<?php

namespace App\Filament\Resources\ResLanguageResource\Pages;

use App\Filament\Resources\ResLanguageResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListResLanguages extends ListRecords
{
    protected static string $resource = ResLanguageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
