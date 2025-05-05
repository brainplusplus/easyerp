<?php

namespace App\Filament\Resources\ResCountryResource\Pages;

use App\Filament\Resources\ResCountryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListResCountries extends ListRecords
{
    protected static string $resource = ResCountryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
