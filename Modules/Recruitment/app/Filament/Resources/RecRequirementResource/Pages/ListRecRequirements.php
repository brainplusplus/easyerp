<?php

namespace Modules\Recruitment\Filament\Resources\RecRequirementResource\Pages;

use Modules\Recruitment\Filament\Resources\RecRequirementResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRecRequirements extends ListRecords
{
    protected static string $resource = RecRequirementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
