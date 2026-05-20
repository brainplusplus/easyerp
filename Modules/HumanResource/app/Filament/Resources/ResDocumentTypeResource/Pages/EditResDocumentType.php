<?php

namespace Modules\HumanResource\Filament\Resources\ResDocumentTypeResource\Pages;

use Modules\HumanResource\Filament\Resources\ResDocumentTypeResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResDocumentType extends EditRecord
{
    protected static string $resource = ResDocumentTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
