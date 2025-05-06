<?php

namespace App\Filament\Resources\ResLocationResource\Pages;

use App\Filament\Resources\ResLocationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListResLocations extends ListRecords
{
    protected static string $resource = ResLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
