<?php

namespace Modules\Recruitment\Filament\Resources\RecJobOpeningResource\Pages;

use Modules\Recruitment\Filament\Resources\RecJobOpeningResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRecJobOpening extends EditRecord
{
    protected static string $resource = RecJobOpeningResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
