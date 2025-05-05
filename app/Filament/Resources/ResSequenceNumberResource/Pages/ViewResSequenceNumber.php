<?php

namespace App\Filament\Resources\ResSequenceNumberResource\Pages;

use App\Filament\Resources\ResSequenceNumberResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewResSequenceNumber extends ViewRecord
{
    protected static string $resource = ResSequenceNumberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
