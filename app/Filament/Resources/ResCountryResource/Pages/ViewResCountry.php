<?php

namespace App\Filament\Resources\ResCountryResource\Pages;

use App\Filament\Resources\ResCountryResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewResCountry extends ViewRecord
{
    protected static string $resource = ResCountryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
