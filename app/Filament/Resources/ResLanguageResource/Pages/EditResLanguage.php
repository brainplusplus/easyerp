<?php

namespace App\Filament\Resources\ResLanguageResource\Pages;

use App\Filament\Resources\ResLanguageResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResLanguage extends EditRecord
{
    protected static string $resource = ResLanguageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
