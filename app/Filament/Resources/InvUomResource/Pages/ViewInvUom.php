<?php

namespace App\Filament\Resources\InvUomResource\Pages;

use App\Filament\Resources\InvUomResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewInvUom extends ViewRecord
{
    protected static string $resource = InvUomResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
