<?php

namespace App\Filament\Resources\ResSequenceNumberResource\Pages;

use App\Filament\Resources\ResSequenceNumberResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResSequenceNumber extends EditRecord
{
    protected static string $resource = ResSequenceNumberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
