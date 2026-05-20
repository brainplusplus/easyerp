<?php

namespace Modules\Recruitment\Filament\Resources\RecJobOpeningResource\Pages;

use Modules\Recruitment\Filament\Resources\RecJobOpeningResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRecJobOpenings extends ListRecords
{
    protected static string $resource = RecJobOpeningResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
