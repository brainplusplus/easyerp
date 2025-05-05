<?php

namespace App\Filament\Resources\ResModuleResource\Pages;

use App\Filament\Resources\ResModuleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListResModules extends ListRecords
{
    protected static string $resource = ResModuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
