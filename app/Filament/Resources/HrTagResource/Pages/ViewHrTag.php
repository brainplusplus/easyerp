<?php

namespace App\Filament\Resources\HrTagResource\Pages;

use App\Filament\Resources\HrTagResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewHrTag extends ViewRecord
{
    protected static string $resource = HrTagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
