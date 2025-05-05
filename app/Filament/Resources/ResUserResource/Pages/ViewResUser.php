<?php

namespace App\Filament\Resources\ResUserResource\Pages;

use App\Filament\Resources\ResUserResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewResUser extends ViewRecord
{
    protected static string $resource = ResUserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
