<?php

namespace App\Filament\Resources\ResModuleResource\Pages;

use App\Filament\Resources\ResModuleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditResModule extends EditRecord
{
    protected static string $resource = ResModuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
