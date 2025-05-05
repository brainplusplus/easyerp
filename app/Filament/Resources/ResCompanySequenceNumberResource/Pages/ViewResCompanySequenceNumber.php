<?php

namespace App\Filament\Resources\ResCompanySequenceNumberResource\Pages;

use App\Filament\Resources\ResCompanySequenceNumberResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewResCompanySequenceNumber extends ViewRecord
{
    protected static string $resource = ResCompanySequenceNumberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
