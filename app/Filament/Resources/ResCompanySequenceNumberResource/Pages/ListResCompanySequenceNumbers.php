<?php

namespace App\Filament\Resources\ResCompanySequenceNumberResource\Pages;

use App\Filament\Resources\ResCompanySequenceNumberResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListResCompanySequenceNumbers extends ListRecords
{
    protected static string $resource = ResCompanySequenceNumberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
