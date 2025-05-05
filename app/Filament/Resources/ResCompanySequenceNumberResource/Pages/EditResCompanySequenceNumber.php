<?php

namespace App\Filament\Resources\ResCompanySequenceNumberResource\Pages;

use App\Filament\Resources\ResCompanySequenceNumberResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResCompanySequenceNumber extends EditRecord
{
    protected static string $resource = ResCompanySequenceNumberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
