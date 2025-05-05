<?php

namespace App\Filament\Resources\ResLanguageResource\Pages;

use App\Filament\Resources\ResLanguageResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewResLanguage extends ViewRecord
{
    protected static string $resource = ResLanguageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
