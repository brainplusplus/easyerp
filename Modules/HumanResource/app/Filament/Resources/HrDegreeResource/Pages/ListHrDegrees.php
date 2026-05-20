<?php

namespace Modules\HumanResource\Filament\Resources\HrDegreeResource\Pages;

use Modules\HumanResource\Filament\Resources\HrDegreeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHrDegrees extends ListRecords
{
    protected static string $resource = HrDegreeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
