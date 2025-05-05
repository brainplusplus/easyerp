<?php

namespace App\Filament\Resources\IrMigrationResource\Pages;

use App\Filament\Resources\IrMigrationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIrMigration extends EditRecord
{
    protected static string $resource = IrMigrationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
