<?php

namespace App\Filament\Resources\ResTableResource\Pages;

use App\Filament\Resources\ResTableResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewResTable extends ViewRecord
{
    protected static string $resource = ResTableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
