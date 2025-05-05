<?php

namespace App\Filament\Resources\ResSessionResource\Pages;

use App\Filament\Resources\ResSessionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResSession extends EditRecord
{
    protected static string $resource = ResSessionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
