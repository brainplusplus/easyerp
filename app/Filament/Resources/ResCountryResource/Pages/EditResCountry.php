<?php

namespace App\Filament\Resources\ResCountryResource\Pages;

use App\Filament\Resources\ResCountryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResCountry extends EditRecord
{
    protected static string $resource = ResCountryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
