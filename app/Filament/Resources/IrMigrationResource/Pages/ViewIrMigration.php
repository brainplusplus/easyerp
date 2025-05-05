<?php

namespace App\Filament\Resources\IrMigrationResource\Pages;

use App\Filament\Resources\IrMigrationResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewIrMigration extends ViewRecord
{
    protected static string $resource = IrMigrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
