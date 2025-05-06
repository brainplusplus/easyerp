<?php

namespace App\Filament\Resources\ResLocationResource\Pages;

use App\Filament\Resources\ResLocationResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewResLocation extends ViewRecord
{
    protected static string $resource = ResLocationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
