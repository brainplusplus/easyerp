<?php

namespace App\Filament\Resources\ResSequenceNumberResource\Pages;

use App\Filament\Resources\ResSequenceNumberResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListResSequenceNumbers extends ListRecords
{
    protected static string $resource = ResSequenceNumberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
